<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreQuestionRequest;
use App\Http\Requests\UpdateQuestionRequest;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuestionController extends Controller
{
    public function store(StoreQuestionRequest $request, Quiz $quiz): RedirectResponse
    {
        $this->authorize('update', $quiz);
        $validated = $request->validated();

        DB::transaction(function () use ($quiz, $validated): void {
            $question = $quiz->questions()->create([
                'question_text' => $validated['question_text'],
                'marks'         => $validated['marks'],
                'order'         => $validated['order'] ?? ((int) $quiz->questions()->max('order') + 1),
            ]);

            foreach ($validated['options'] as $option) {
                $question->options()->create([
                    'option_text' => $option['option_text'],
                    'is_correct'  => (bool) $option['is_correct'],
                ]);
            }

            $this->syncTotalMarks($quiz);
        });

        return back()->with('success', 'Question added successfully.');
    }

    public function update(UpdateQuestionRequest $request, Question $question): RedirectResponse
    {
        $this->authorize('update', $question->quiz);
        $validated = $request->validated();

        DB::transaction(function () use ($question, $validated): void {
            $question->update([
                'question_text' => $validated['question_text'],
                'marks'         => $validated['marks'],
                'order'         => $validated['order'] ?? $question->order,
            ]);

            $question->options()->delete();

            foreach ($validated['options'] as $option) {
                $question->options()->create([
                    'option_text' => $option['option_text'],
                    'is_correct'  => (bool) $option['is_correct'],
                ]);
            }

            $this->syncTotalMarks($question->quiz);
        });

        return back()->with('success', 'Question updated successfully.');
    }

    public function destroy(Question $question): RedirectResponse
    {
        $this->authorize('delete', $question->quiz);
        $quiz = $question->quiz;

        $question->delete();
        $this->syncTotalMarks($quiz);

        return back()->with('success', 'Question deleted successfully.');
    }

    /**
     * Bulk-import questions from an uploaded CSV file.
     *
     * Expected CSV format (with header row):
     *   question_text,marks,options,correct_index
     *
     * - question_text : any non-empty string
     * - marks         : integer >= 1
     * - options       : pipe-separated values, 2–6 entries, each non-empty
     * - correct_index : 1-based integer pointing to the correct option
     */
    public function importCsv(Request $request, Quiz $quiz): RedirectResponse
    {
        $this->authorize('update', $quiz);

        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $path = $request->file('csv_file')->getRealPath();
        $handle = fopen($path, 'r');

        if ($handle === false) {
            return back()->withErrors(['csv_file' => 'Could not read the uploaded file.']);
        }

        // Skip header row
        $header = fgetcsv($handle);

        $rowErrors   = [];
        $imported    = 0;
        $rowNumber   = 1; // starts at 2 because row 1 is header

        DB::transaction(function () use ($handle, $quiz, &$rowErrors, &$imported, &$rowNumber): void {
            $nextOrder = ((int) $quiz->questions()->max('order')) + 1;

            while (($row = fgetcsv($handle)) !== false) {
                $rowNumber++;

                // Skip completely blank rows
                if (count(array_filter($row, fn ($v) => trim($v) !== '')) === 0) {
                    continue;
                }

                $errors = $this->validateCsvRow($row, $rowNumber);

                if (!empty($errors)) {
                    foreach ($errors as $err) {
                        $rowErrors[] = $err;
                    }
                    continue;
                }

                [$questionText, $marks, $optionsPipe, $correctIndex] = array_pad($row, 4, null);

                $questionText = trim($questionText);
                $marks        = (int) trim($marks);
                $options      = array_map('trim', explode('|', trim($optionsPipe)));
                $correctIdx   = ((int) trim($correctIndex)) - 1; // convert to 0-based

                $question = $quiz->questions()->create([
                    'question_text' => $questionText,
                    'marks'         => $marks,
                    'order'         => $nextOrder++,
                ]);

                foreach ($options as $i => $optionText) {
                    $question->options()->create([
                        'option_text' => $optionText,
                        'is_correct'  => ($i === $correctIdx),
                    ]);
                }

                $imported++;
            }

            // Recalculate total marks once after all inserts
            $this->syncTotalMarks($quiz);
        });

        fclose($handle);

        if ($imported === 0 && !empty($rowErrors)) {
            return back()->with('csv_errors', $rowErrors)
                         ->withErrors(['csv_file' => 'No questions were imported due to validation errors.']);
        }

        $message = "{$imported} question(s) imported successfully.";
        if (!empty($rowErrors)) {
            $message .= ' Some rows were skipped due to errors (see below).';
        }

        return back()
            ->with('success', $message)
            ->with('csv_errors', $rowErrors);
    }

    // ─────────────────────────────────────────────────────────────────────────

    private function validateCsvRow(array $row, int $rowNumber): array
    {
        $errors = [];
        $row    = array_pad($row, 4, null);

        [$questionText, $marks, $optionsPipe, $correctIndex] = $row;

        // question_text
        if (empty(trim((string) $questionText))) {
            $errors[] = "Row {$rowNumber}: question_text is required.";
        }

        // marks
        $marksVal = trim((string) $marks);
        if (!ctype_digit($marksVal) || (int) $marksVal < 1) {
            $errors[] = "Row {$rowNumber}: marks must be an integer ≥ 1 (got: \"{$marksVal}\").";
        }

        // options
        $options = array_map('trim', explode('|', trim((string) $optionsPipe)));
        $options = array_filter($options, fn ($o) => $o !== '');

        if (count($options) < 2 || count($options) > 6) {
            $errors[] = "Row {$rowNumber}: options must be 2–6 pipe-separated values (got " . count($options) . ").";
        }

        // correct_index
        $correctIdx = trim((string) $correctIndex);
        if (!ctype_digit($correctIdx) || (int) $correctIdx < 1 || (int) $correctIdx > count($options)) {
            $errors[] = "Row {$rowNumber}: correct_index must be a number between 1 and " . count($options) . " (got: \"{$correctIdx}\").";
        }

        return $errors;
    }

    private function syncTotalMarks(Quiz $quiz): void
    {
        $quiz->update([
            'total_marks' => (int) $quiz->questions()->sum('marks'),
        ]);
    }
}
