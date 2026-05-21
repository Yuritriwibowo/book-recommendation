<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Http\Request;

class ImportController extends Controller
{
    public function index()
    {
        return view('admin.import.index');
    }

    /*
    |--------------------------------------------------------------------------
    | IMPORT BOOKS
    |--------------------------------------------------------------------------
    */

    public function importBooks(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt'
        ]);

        set_time_limit(0);

        $file = fopen($request->file('file'), 'r');

        $delimiter = $this->detectCsvDelimiter($file);

        // skip header
        fgetcsv($file, 10000, $delimiter);

        while (($row = fgetcsv($file, 10000, $delimiter)) !== false) {

            $isbn = isset($row[0])
                ? trim(preg_replace('/[^a-zA-Z0-9]/', '', $row[0]))
                : null;

            if (!$isbn || strlen($isbn) > 20) {
                continue;
            }

            $image = '';

            for ($i = 5; $i <= 7; $i++) {

                if (isset($row[$i]) && !empty(trim($row[$i]))) {

                    $imageUrl = trim($row[$i]);

                    if (filter_var($imageUrl, FILTER_VALIDATE_URL)) {
                        $image = $imageUrl;
                        break;
                    }
                }
            }

            Book::updateOrCreate(
                [
                    'isbn' => $isbn
                ],
                [
                    'title' => isset($row[1]) ? trim($row[1]) : '',
                    'author' => isset($row[2]) ? trim($row[2]) : '',
                    'year' => (
                        isset($row[3]) &&
                        is_numeric($row[3])
                    ) ? trim($row[3]) : null,

                    'publisher' => isset($row[4])
                        ? trim($row[4])
                        : '',

                    'image' => $image,

                    'price' => rand(50000, 150000),

                    'stock' => rand(1, 50),
                ]
            );
        }

        fclose($file);

        return back()->with(
            'success',
            'Books imported successfully'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | IMPORT RATINGS
    |--------------------------------------------------------------------------
    */

    public function importRatings(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt'
        ]);

        set_time_limit(0);

        $file = fopen($request->file('file'), 'r');

        $delimiter = $this->detectCsvDelimiter($file);

        $defaultPassword = bcrypt('password');

        // skip header
        fgetcsv($file, 10000, $delimiter);

        while (($row = fgetcsv($file, 10000, $delimiter)) !== false) {

            if (count($row) < 3) {
                continue;
            }

            $userId = $this->sanitizeCsvValue($row[0] ?? '');

            $isbn = $this->sanitizeCsvValue($row[1] ?? '');

            $rating = $this->sanitizeCsvValue($row[2] ?? '');

            if (
                $userId === '' ||
                $isbn === '' ||
                $rating === ''
            ) {
                continue;
            }

            $user = User::firstOrCreate(
                [
                    'email' => 'user' . $userId . '@gmail.com'
                ],
                [
                    'name' => 'User ' . $userId,
                    'password' => $defaultPassword,
                    'role' => 'user',
                    'location' => 'Unknown',
                    'age' => 18
                ]
            );

            $book = Book::where('isbn', $isbn)->first();

            if (!$book) {
                continue;
            }

            Rating::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'book_id' => $book->id
                ],
                [
                    'rating' => (int) $rating
                ]
            );
        }

        fclose($file);

        return back()->with(
            'success',
            'Ratings imported successfully'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | IMPORT USERS
    |--------------------------------------------------------------------------
    */

    public function importUsers(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt'
        ]);

        set_time_limit(0);

        $success = 0;
        $failed = 0;
        $errors = [];

        $file = fopen($request->file('file'), 'r');

        if (!$file) {

            return back()->withErrors([
                'Gagal membuka file CSV.'
            ]);
        }

        $delimiter = $this->detectCsvDelimiter($file);

        $defaultPassword = bcrypt('password');

        // skip header
        fgetcsv($file, 10000, $delimiter);

        $line = 1;

        // izinkan isi manual primary key id
        User::unguard();

        while (($row = fgetcsv($file, 10000, $delimiter)) !== false) {

            $line++;

            try {

                if (count($row) < 3) {

                    $failed++;

                    $errors[] = "Baris {$line}: jumlah kolom tidak sesuai.";

                    continue;
                }

                // CSV
                $csvId = trim($row[0] ?? '');

                $location = trim($row[1] ?? '');

                $age = trim($row[2] ?? '');

                // validasi
                if ($csvId === '') {

                    $failed++;

                    $errors[] = "Baris {$line}: User-ID kosong.";

                    continue;
                }

                if (!is_numeric($csvId)) {

                    $failed++;

                    $errors[] = "Baris {$line}: User-ID harus angka.";

                    continue;
                }

                if ($age !== '' && !is_numeric($age)) {

                    $failed++;

                    $errors[] = "Baris {$line}: Age harus angka.";

                    continue;
                }

                $email = 'user' . $csvId . '@gmail.com';

                // cari berdasarkan id csv
                $user = User::find((int)$csvId);

                // kalau belum ada → buat baru
                if (!$user) {

                    $user = new User();

                    // isi PRIMARY KEY manual
                    $user->id = (int)$csvId;
                }

                $user->name = 'User ' . $csvId;

                $user->email = $email;

                $user->password = $defaultPassword;

                $user->role = 'user';

                $user->location = !empty($location)
                    ? $location
                    : 'Unknown';

                $user->age = $age !== ''
                    ? (int)$age
                    : null;

                $user->save();

                $success++;
            } catch (\Exception $e) {

                $failed++;

                $errors[] = "Baris {$line}: " . $e->getMessage();
            }
        }

        User::reguard();

        fclose($file);

        return back()
            ->with(
                'success',
                "Import selesai. Berhasil: {$success}, Gagal: {$failed}"
            )
            ->withErrors($errors);
    }
    /*
    |--------------------------------------------------------------------------
    | DETECT CSV DELIMITER
    |--------------------------------------------------------------------------
    */

    protected function detectCsvDelimiter($file)
    {
        $firstLine = fgets($file);

        if ($firstLine === false) {
            return ',';
        }

        rewind($file);

        $semicolonCount = substr_count($firstLine, ';');

        $commaCount = substr_count($firstLine, ',');

        return $semicolonCount >= $commaCount
            ? ';'
            : ',';
    }

    /*
    |--------------------------------------------------------------------------
    | SANITIZE CSV VALUE
    |--------------------------------------------------------------------------
    */

    protected function sanitizeCsvValue($value)
    {
        return trim(
            (string) $value,
            " \t\n\r\0\x0B\"'"
        );
    }
}
