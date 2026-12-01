<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\News;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        $categories = collect(['Teknologi', 'Olahraga', 'Ekonomi', 'Pendidikan'])
            ->map(fn ($name) => Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
            ]));

        $titles = [
            'Perkembangan Kecerdasan Buatan di Indonesia',
            'Timnas Siap Menghadapi Turnamen Regional',
            'Rupiah Menguat di Tengah Ketidakpastian Global',
            'Kampus Luncurkan Program Beasiswa Baru',
            'Startup Lokal Raih Pendanaan Seri A',
            'Atlet Muda Pecahkan Rekor Nasional',
            'Inflasi Terkendali, Daya Beli Masyarakat Stabil',
            'Kurikulum Baru Mulai Diterapkan di Sekolah',
        ];

        $body = "Ini adalah isi berita contoh untuk keperluan tugas praktikum Framework Programming. "
            . "Paragraf ini menjelaskan latar belakang peristiwa secara singkat dan jelas.\n\n"
            . "Paragraf kedua memuat keterangan dari narasumber serta data pendukung yang relevan. "
            . "Pembaca dapat memahami konteks berita secara menyeluruh.\n\n"
            . "Paragraf terakhir berisi penutup dan prospek ke depan terkait topik yang dibahas.";

        foreach ($titles as $i => $title) {
            $news = new News([
                'category_id' => $categories[$i % 4]->id,
                'title' => $title,
                'slug' => Str::slug($title) . '-' . ($i + 1),
                'content' => $body,
                'image' => $this->downloadImage($i + 1),
                'status' => 'published',
                'is_slider' => $i < 4,
            ]);
            $news->user_id = $user->id; // diisi manual karena tidak fillable
            $news->save();
        }
    }

    private function downloadImage(int $i): ?string
    {
        try {
            $res = Http::withoutVerifying()->timeout(20)
                ->get("https://picsum.photos/seed/berita{$i}/1200/600");

            if ($res->successful()) {
                $path = "news/seed-{$i}.jpg";
                Storage::disk('public')->put($path, $res->body());
                return $path;
            }
        } catch (\Throwable $e) {
            // abaikan, berita tetap dibuat tanpa gambar
        }

        return null;
    }
}