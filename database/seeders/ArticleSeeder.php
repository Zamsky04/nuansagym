<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Article;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample article with proper formatting
        Article::create([
            'title' => '10 Tips Memulai Fitness untuk Pemula di GymFit Pro',
            'slug' => '10-tips-memulai-fitness-untuk-pemula-di-gymfit-pro',
            'excerpt' => 'Panduan lengkap untuk pemula yang ingin memulai perjalanan fitness mereka di GymFit Pro. Pelajari tips dasar, latihan yang tepat, dan cara mencapai tujuan fitness Anda dengan aman dan efektif.',
            'content' => $this->getSampleContent(),
            'featured_image' => null, // Will use default image
            'meta_title' => '10 Tips Memulai Fitness untuk Pemula - GymFit Pro Tangerang',
            'meta_description' => 'Panduan lengkap fitness untuk pemula di GymFit Pro Tangerang. Tips latihan, nutrisi, dan cara mencapai tujuan fitness dengan aman. Mulai perjalanan sehat Anda sekarang!',
            'meta_keywords' => 'gymfit pro, fitness pemula, gym tangerang, tips fitness, latihan pemula, fitness center, olahraga, kesehatan, workout, personal trainer',
            'views' => rand(150, 500),
            'is_active' => true,
            'author_id' => null,
            'created_at' => now()->subDays(rand(1, 30)),
            'updated_at' => now()->subDays(rand(1, 30)),
        ]);

        // Additional sample articles
        $additionalArticles = [
            [
                'title' => 'Manfaat Cardio vs Weight Training: Mana yang Lebih Baik?',
                'excerpt' => 'Perbedaan dan manfaat cardio dan weight training untuk mencapai tujuan fitness yang berbeda. Temukan kombinasi terbaik untuk program latihan Anda.',
                'content' => $this->getCardioContent(),
                'meta_keywords' => 'cardio, weight training, gym tangerang, fitness center, latihan beban, kardio'
            ],
            [
                'title' => 'Nutrisi Pre dan Post Workout yang Tepat untuk Maksimalkan Hasil',
                'excerpt' => 'Panduan nutrisi sebelum dan sesudah workout untuk memaksimalkan performa dan recovery. Tips makanan dan suplemen yang direkomendasikan.',
                'content' => $this->getNutritionContent(),
                'meta_keywords' => 'nutrisi fitness, pre workout, post workout, diet sehat, protein, gymfit pro'
            ],
            [
                'title' => 'Program Latihan 12 Minggu untuk Transformasi Tubuh',
                'excerpt' => 'Program latihan terstruktur selama 12 minggu untuk transformasi tubuh maksimal. Cocok untuk semua level dengan panduan detail dari personal trainer.',
                'content' => $this->getWorkoutProgramContent(),
                'meta_keywords' => 'program latihan, transformasi tubuh, 12 minggu, personal trainer, gym program'
            ]
        ];

        foreach ($additionalArticles as $index => $articleData) {
            Article::create([
                'title' => $articleData['title'],
                'slug' => Str::slug($articleData['title']),
                'excerpt' => $articleData['excerpt'],
                'content' => $articleData['content'],
                'featured_image' => null,
                'meta_title' => $articleData['title'] . ' - GymFit Pro',
                'meta_description' => Str::limit($articleData['excerpt'], 155) . ' - GymFit Pro Fitness Center Tangerang',
                'meta_keywords' => $articleData['meta_keywords'],
                'views' => rand(50, 300),
                'is_active' => true,
                'author_id' => null,
                'created_at' => now()->subDays(rand(1, 60)),
                'updated_at' => now()->subDays(rand(1, 60)),
            ]);
        }
    }

    private function getSampleContent()
    {
        return '<h2>Mengapa Memulai Fitness itu Penting?</h2>

<p>Memulai perjalanan fitness adalah salah satu keputusan terbaik yang bisa kamu buat untuk kesehatan jangka panjang. Di GymFit Pro, kami memahami bahwa langkah pertama seringkali yang paling menantang. Artikel ini akan membantu kamu memulai dengan percaya diri.</p>

<h3>1. Tentukan Tujuan yang Jelas</h3>

<p>Sebelum memulai program latihan, penting untuk menetapkan tujuan yang spesifik dan realistis:</p>

<ul>
<li><strong>Penurunan berat badan</strong> - Target 0.5-1 kg per minggu</li>
<li><strong>Peningkatan massa otot</strong> - Fokus pada progressive overload</li>
<li><strong>Peningkatan stamina</strong> - Kombinasi cardio dan strength training</li>
<li><strong>Kesehatan umum</strong> - Konsistensi latihan 3-4x seminggu</li>
</ul>

<h3>2. Konsultasi dengan Personal Trainer</h3>

<p>Tim personal trainer profesional di GymFit Pro siap membantu kamu:</p>

<blockquote>
<p>"Setiap orang memiliki kondisi fisik dan tujuan yang berbeda. Konsultasi dengan trainer membantu merancang program yang tepat dan aman untuk kamu." - <em>Tim GymFit Pro</em></p>
</blockquote>

<h3>3. Mulai dengan Latihan Dasar</h3>

<p>Fokus pada gerakan-gerakan fundamental terlebih dahulu:</p>

<ol>
<li><strong>Squat</strong> - Untuk kekuatan kaki dan glutes</li>
<li><strong>Push-up</strong> - Untuk dada, bahu, dan triceps</li>
<li><strong>Plank</strong> - Untuk core stability</li>
<li><strong>Walking/Jogging</strong> - Untuk cardio base</li>
</ol>

<h3>4. Perhatikan Teknik yang Benar</h3>

<p>Teknik yang salah dapat menyebabkan cedera. Pastikan kamu:</p>

<ul>
<li>Memahami form yang benar untuk setiap gerakan</li>
<li>Mulai dengan beban ringan</li>
<li>Tingkatkan intensitas secara bertahap</li>
<li>Dengarkan tubuh kamu</li>
</ul>

<h3>5. Buat Jadwal Latihan yang Konsisten</h3>

<p>Konsistensi lebih penting daripada intensitas tinggi yang tidak berkelanjutan:</p>

<ul>
<li><strong>Pemula:</strong> 3x seminggu, 45-60 menit per sesi</li>
<li><strong>Intermediate:</strong> 4-5x seminggu dengan variasi latihan</li>
<li><strong>Advanced:</strong> 5-6x seminggu dengan periodization</li>
</ul>

<h3>6. Nutrisi yang Mendukung</h3>

<p>Fitness bukan hanya tentang latihan, tapi juga nutrisi yang tepat:</p>

<ul>
<li>Protein untuk recovery dan pertumbuhan otot</li>
<li>Karbohidrat untuk energi</li>
<li>Lemak sehat untuk hormon</li>
<li>Hidrasi yang cukup (2-3 liter per hari)</li>
</ul>

<h3>7. Recovery dan Istirahat</h3>

<p>Otot tumbuh saat istirahat, bukan saat latihan. Pastikan kamu:</p>

<ul>
<li>Tidur 7-9 jam per malam</li>
<li>Berikan waktu recovery 48 jam untuk otot yang sama</li>
<li>Lakukan stretching dan mobility work</li>
</ul>

<h3>8. Track Progress Kamu</h3>

<p>Monitoring kemajuan akan memotivasi kamu untuk terus konsisten:</p>

<ul>
<li>Catat berat badan dan pengukuran tubuh</li>
<li>Foto progress mingguan</li>
<li>Record beban dan repetisi latihan</li>
<li>Monitor tingkat energi dan mood</li>
</ul>

<h3>9. Bergabung dengan Komunitas</h3>

<p>Di GymFit Pro, kamu akan menemukan komunitas yang supportif:</p>

<ul>
<li>Group fitness classes</li>
<li>Partner workout buddy</li>
<li>Sharing tips dan motivasi</li>
<li>Events dan kompetisi friendly</li>
</ul>

<h3>10. Sabar dan Nikmati Prosesnya</h3>

<p>Hasil fitness tidak terjadi dalam semalam. Yang terpenting adalah:</p>

<blockquote>
<p>"Fitness adalah journey, bukan destination. Nikmati setiap progress kecil dan rayakan pencapaian kamu."</p>
</blockquote>

<h2>Siap Memulai di GymFit Pro?</h2>

<p>Tim profesional kami di GymFit Pro Tangerang siap membantu kamu memulai perjalanan fitness dengan aman dan efektif. Dengan fasilitas lengkap dan program yang disesuaikan dengan kebutuhan kamu, tidak ada alasan untuk menunda lagi.</p>

<p><strong>Hubungi kami sekarang untuk konsultasi gratis dan dapatkan program fitness yang tepat untuk kamu!</strong></p>';
    }

    private function getCardioContent()
    {
        return '<h2>Memahami Perbedaan Cardio dan Weight Training</h2>

<p>Dalam dunia fitness, dua jenis latihan yang paling populer adalah cardio dan weight training. Keduanya memiliki manfaat unik dan dapat dikombinasikan untuk hasil optimal.</p>

<h3>Manfaat Cardio</h3>

<ul>
<li>Meningkatkan kesehatan jantung</li>
<li>Membakar kalori lebih banyak selama latihan</li>
<li>Meningkatkan stamina dan endurance</li>
<li>Mengurangi stress dan anxiety</li>
</ul>

<h3>Manfaat Weight Training</h3>

<ul>
<li>Membangun massa otot</li>
<li>Meningkatkan metabolisme basal</li>
<li>Memperkuat tulang dan sendi</li>
<li>Membentuk postur tubuh yang baik</li>
</ul>

<p>Di GymFit Pro, kami menyarankan kombinasi keduanya untuk hasil yang maksimal. Konsultasikan dengan trainer kami untuk program yang sesuai dengan tujuan kamu.</p>';
    }

    private function getNutritionContent()
    {
        return '<h2>Pentingnya Nutrisi dalam Fitness</h2>

<p>Nutrisi yang tepat adalah kunci keberhasilan program fitness kamu. Tanpa dukungan nutrisi yang baik, latihan keras di gym tidak akan memberikan hasil maksimal.</p>

<h3>Pre-Workout Nutrition</h3>

<p>Makanan sebelum latihan harus memberikan energi tanpa membuat perut terasa berat:</p>

<ul>
<li>Konsumsi 1-2 jam sebelum latihan</li>
<li>Karbohidrat kompleks untuk energi berkelanjutan</li>
<li>Protein ringan untuk mencegah katabolisme otot</li>
<li>Hindari makanan tinggi lemak dan serat</li>
</ul>

<h3>Post-Workout Nutrition</h3>

<p>Window recovery 30-60 menit setelah latihan adalah waktu penting untuk nutrisi:</p>

<ul>
<li>Protein untuk repair dan growth otot</li>
<li>Karbohidrat untuk mengisi ulang glycogen</li>
<li>Hidrasi untuk mengganti cairan yang hilang</li>
</ul>

<blockquote>
<p>"Nutrition is 70% of your results. You cannot out-train a bad diet." - GymFit Pro Nutritionist</p>
</blockquote>';
    }

    private function getWorkoutProgramContent()
    {
        return '<h2>Program Transformasi 12 Minggu</h2>

<p>Program transformasi tubuh 12 minggu di GymFit Pro dirancang secara sistematis untuk memberikan hasil maksimal dengan pendekatan yang terstruktur dan progresif.</p>

<h3>Phase 1: Foundation (Minggu 1-4)</h3>

<p>Fase ini fokus pada membangun dasar yang kuat:</p>

<ul>
<li><strong>Tujuan:</strong> Adaptasi tubuh dan pembelajaran teknik</li>
<li><strong>Frekuensi:</strong> 3-4x per minggu</li>
<li><strong>Durasi:</strong> 45-60 menit per sesi</li>
<li><strong>Focus:</strong> Full body workout dengan compound movements</li>
</ul>

<h3>Phase 2: Development (Minggu 5-8)</h3>

<p>Intensitas ditingkatkan dengan variasi latihan:</p>

<ul>
<li><strong>Tujuan:</strong> Peningkatan strength dan endurance</li>
<li><strong>Frekuensi:</strong> 4-5x per minggu</li>
<li><strong>Split:</strong> Upper/Lower body atau Push/Pull/Legs</li>
<li><strong>Progressive overload:</strong> Peningkatan beban 5-10% setiap minggu</li>
</ul>

<h3>Phase 3: Transformation (Minggu 9-12)</h3>

<p>Fase final dengan intensitas maksimal:</p>

<ul>
<li><strong>Tujuan:</strong> Fat loss dan muscle definition</li>
<li><strong>Frekuensi:</strong> 5-6x per minggu</li>
<li><strong>Kombinasi:</strong> Strength training + HIIT cardio</li>
<li><strong>Nutrition:</strong> Diet yang lebih ketat untuk cutting</li>
</ul>

<h3>Sample Weekly Schedule</h3>

<p><strong>Minggu 1-4 (Foundation):</strong></p>
<ul>
<li>Senin: Full Body Strength</li>
<li>Selasa: Cardio (30 menit)</li>
<li>Rabu: Full Body Strength</li>
<li>Kamis: Active Recovery/Yoga</li>
<li>Jumat: Full Body Strength</li>
<li>Sabtu: Cardio + Core</li>
<li>Minggu: Rest</li>
</ul>

<blockquote>
<p>"Consistency beats perfection. Stick to the program and trust the process." - GymFit Pro Head Trainer</p>
</blockquote>

<h3>Tracking Progress</h3>

<p>Setiap 2 minggu, kamu akan melakukan assessment:</p>

<ul>
<li>Body composition analysis</li>
<li>Progress photos</li>
<li>Strength benchmarks</li>
<li>Cardiovascular fitness test</li>
</ul>

<h3>Nutrisi Support</h3>

<p>Program ini juga dilengkapi dengan panduan nutrisi:</p>

<ul>
<li>Meal planning sesuai fase program</li>
<li>Supplement recommendations</li>
<li>Hydration guidelines</li>
<li>Cheat meal strategies</li>
</ul>

<p><strong>Ready untuk transformasi? Daftar program 12 minggu di GymFit Pro sekarang dan rasakan perbedaannya!</strong></p>';
    }
}
