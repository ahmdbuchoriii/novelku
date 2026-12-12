<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Novel;
use Illuminate\Database\Seeder;

class NovelSeeder extends Seeder
{
    /**
     * @var array<string, list<array{title: string, synopsis: string, content: string}>>
     */
    private const STORIES_BY_CATEGORY = [
        'Romance' => [
            [
                'title' => 'Hujan di Malioboro',
                'synopsis' => 'Aruna, penjaga toko buku bekas di Yogyakarta, bertemu Raka, fotografer yang sedang mencari jejak masa kecilnya.',
                'content' => <<<'STORY'
BAB I - Toko di Tengah Hujan

Aruna selalu menutup toko bukunya tepat sebelum hujan turun. Toko tua di sudut Malioboro itu hanya berukuran enam kali empat meter, tetapi rak-raknya menyimpan ribuan perjalanan yang pernah ditulis orang lain. Setiap sore, Aruna menyusun buku bekas menurut bau kertasnya: yang paling lembap di sudut terdekat pintu, dan yang masih kuat di dekat jendela.

Suatu sore, hujan membasahi jalanan lebih cepat dari biasanya. Aruna baru saja mematikan lampu depan ketika seorang pemuda berlari masuk sambil melindungi kamera tua di balik jaket cokelatnya.

"Maaf," katanya sambil terengah. "Saya melihat lampunya masih menyala."

"Sudah hampir mati," jawab Aruna sambil menggelengkan kepala sambil tersenyum.

Pemuda itu memperkenalkan dirinya sebagai Raka, fotografer dari Jakarta yang sedang mencari jejak masa kecil ibunya. Ibu Raka pernah tinggal di Yogyakarta dan sering menjual buku di pasar malioboro. Sebelum meninggal, ia meninggalkan satu kalimat yang terus Raka ingat: "Cari aku di toko buku yang pintunya berderit."

Aruna membuka pintu masuk. Engsel toko berderit keras.

BAB II - Catatan yang Hilang

Raka membawa satu kotak kecil berisi tiket lama, potongan koran, dan foto hitam-putih seorang wanita muda berdiri di depan toko. Aruna mengenali sudut ruangan itu meski bangunan sempat direnovasi. Di belakang foto tertulis nama toko lama yang kini menjadi milik keluarganya.

"Ibu saya punya meja khusus di sini," kata Raka.

Aruna membawa Raka ke bagian belakang, tepat di bawah kipas yang berderit jika angin terlalu kencang. Mereka membongkar tumpukan buku sampai lampu jalan Malioboro mulai menyala. Selembar catatan tidak ditemukan di buku-buku lama, tetapi Raka menemukan sebuah amplop tersembunyi di bawah laci meja.

Di dalam amplop ada foto kecil Raka saat berumur lima tahun. Di punggungnya tertulis alamat toko dan kalimat, "Jika tersesat, carilah tempat yang membuatmu merasa pulang."

Raka terdiam lama. Untuk pertama kalinya, Aruna melihat pemuda yang berwajah tenang itu menangis tanpa suara. Aruna tidak bertanya lagi. Ia hanya menyalakan teko dan membuat dua cangkir kopi.

BAB III - Hujan yang Mengubah Aruna

Sejak hari itu Raka sering datang ke toko. Kadang ia membawa kamera dan memotret lorong-lorong Malioboro. Kadang ia hanya duduk sambil membaca buku cerita kepada anak-anak yang datang sore.

Aruna menyadari bahwa Raka tidak selalu datang untuk mencari masa lalu. Kadang ia datang karena takut masa depannya kehilangan arah. Aruna pun mulai bercerita tentang ibunya, yang dulu membuka toko itu sambil menjahit gorden agar bisa membayar sewa rumah.

Mereka berbeda dalam banyak hal. Aruna suka merencanakan; Raka lebih senang mengikuti jalan. Aruna berpikir bahwa rumah adalah tempat tetap berdiri; Raka berpikir rumah adalah orang yang menunggu kita pulang.

"Sebentar lagi saya harus kembali ke Jakarta," kata Raka suatu malam.

Aruna membalas dengan senyum tipis. "Saya tahu."

"Tapi saya ingin tahu apakah kita masih bisa berbicara setelah itu."

Aruna menatap hujan di luar jendela. "Jika ini benar-benar penting, jaraknya bukan alasan."

BAB IV - Keputusan di Ambang Pintu

Keesokan paginya, Raka memutuskan untuk memperluas pencariannya. Ia menemukan bahwa ibunya pernah menjadi sukarelawan membaca buku untuk anak-anak sekitar Malioboro. Raka dan Aruna mengumpulkan foto lama, catatan, dan cerita dari warga sekitar untuk dibuat menjadi satu buku kecil.

Proyek itu membuat toko Aruna semakin ramai. Anak-anak datang untuk membaca, para fotografer berkunjung untuk melihat album masa lalu, dan beberapa pelanggan lama menawarkan surat-surat yang disimpan sejak puluhan tahun.

Namun, waktu Raka di Yogyakarta semakin sempit. Pekerjaannya di Jakarta menuntut kepulangan, sementara kontrak Aruna sebagai penjaga toko hampir habis. Pemilik bangunan ingin menjadikannya butik pakaian.

Pada malam penutupan toko yang mungkin terakhir, Raka meletakkan kamera dan amplop di meja. "Saya bisa membawa proyek ini ke Jakarta," katanya.

"Kalau toko ini tutup, ke mana saya membawa semua ini?"

Raka tidak menjawab.

BAB V - Rumah untuk Semua Cerita

Pagi berikutnya, Aruna membuat keputusan. Ia mengajak Raka dan warga sekitar untuk mengajukan proposal terhadap pemilik bangunan. Toko itu bukan sekadar tempat menjual buku bekas, melainkan ruang baca bagi anak-anak dan arsip sejarah kecil bagi Malioboro.

Aruna menawarkan diri mengelola toko sebagai perpustakaan komunitas dengan jadwal sukarelawan. Raka menawarkan untuk mendokumentasikan kegiatan tersebut, sambil terus bekerja sebagai fotografer di Jakarta.

Pemilik bangunan akhirnya setuju setelah melihat bahwa toko itu dapat hidup kembali dengan bentuk yang lebih bermakna. Ruang belakang dibersihkan, rak-rak lama diperbaiki, dan meja kayu tempat Raka bertemu ibunya dipasang kembali di dekat jendela.

Di atas pintu, Aruna menggantung sebuah papan baru bertuliskan: "Rumah Cerita Malioboro".

BAB VI - Hujan yang Pulang

Beberapa bulan kemudian, Raka kembali ke Yogyakarta. Ia membawa foto-foto baru yang ia ambil dari perjalanan ibunya, dan sebuah buku tipis berisi catatan yang telah disusun bersama Aruna.

Ketika hujan turun di sore itu, dua orang itu berdiri di depan toko. Aruna menutup pintu seperti biasanya, tetapi kali ini ia tidak menutup lembaran hidupnya. Raka menyerahkan satu foto pada Aruna: foto keluarga mereka berdua yang diambil anak-anak di ruang baca.

"Saya sudah pulang," kata Raka.

Aruna tersenyum dan menyambutnya. "Saya tahu."

Di belakang foto itu tertulis alamat toko lama yang kini menjadi rumah baru mereka: Jalan Malioboro, tempat hujan tidak lagi memisahkan dua orang yang belajar bahwa masa lalu dapat menjadi jembatan, bukan penghalang.

Malam itu, lampu toko tetap menyala sedikit lebih lama. Tumpukan buku ditata rapi, kopi menghangat di atas meja, dan dua kursi disiapkan di sudut ruangan. Hujan melewati atap pelan, seperti cerita yang akhirnya menemukan akhir yang layak untuk dinikmati dari awal lagi.
STORY,
            ],
            [
                'title' => 'Surat di Bawah Pohon Ketapang',
                'synopsis' => 'Dua relawan taman baca di sebuah kampung pesisir menemukan surat lama yang mengubah cara mereka memandang satu sama lain.',
                'content' => <<<'STORY'
Nisa dan Bagas sama-sama menjadi relawan di taman baca kampung. Nisa menyukai buku cerita, sedangkan Bagas lebih senang memperbaiki rak yang selalu miring. Mereka sering berdebat tentang warna dinding, tetapi selalu sepakat membacakan cerita untuk anak-anak setiap sore.

Suatu hari, sebuah amplop jatuh dari celah pohon ketapang di halaman. Surat itu ditulis bertahun-tahun lalu oleh seorang anak yang berharap taman baca tetap hidup. Nisa mengenali tulisan tangan itu sebagai milik nenek Bagas. Bagas pun bercerita bahwa neneknya pernah mengelola tempat itu seorang diri.

Mereka mengadakan malam baca untuk mengenang sang nenek. Anak-anak datang membawa lampu dan makanan dari rumah. Setelah acara usai, Bagas menyerahkan buku kosong kepada Nisa. "Biar kita tulis cerita berikutnya bersama," katanya. Nisa tersenyum, lalu mulai menulis di halaman pertama.
STORY,
            ],
        ],
        'Horor' => [
            [
                'title' => 'Ketukan Kamar Tujuh',
                'synopsis' => 'Di rumah indekos tua di Bandung, Rani mendengar ketukan dari kamar kosong yang kuncinya sudah lama hilang.',
                'content' => <<<'STORY'
Rani baru seminggu tinggal di sebuah indekos di Bandung ketika ia mendengar tiga ketukan dari kamar nomor tujuh. Kamar itu selalu terkunci dan pemilik rumah berkata tidak ada yang tinggal di sana. Setiap malam Jumat, ketukan itu terdengar lagi, disusul suara seseorang menyebut nama Rani.

Karena penasaran, Rani mencari tahu dari penjaga warung sebelah. Kamar itu dahulu milik putri pemilik indekos yang pergi merantau tanpa sempat berpamitan. Rani menemukan kotak surat lama di loteng dan membaca sepucuk surat yang tidak pernah terkirim.

Malam berikutnya, ia meletakkan surat itu di depan kamar tujuh. Ketukan terdengar sekali, lalu sunyi. Pagi harinya, pintu kamar terbuka sendiri. Tidak ada hantu di dalamnya, hanya jendela yang menghadap jalan dan sebuah foto keluarga yang berdebu. Sejak malam itu, tidak ada lagi ketukan.
STORY,
            ],
            [
                'title' => 'Perahu di Teluk Senja',
                'synopsis' => 'Seorang nelayan muda mengikuti cahaya dari perahu kosong yang selalu muncul di teluk dekat desanya.',
                'content' => <<<'STORY'
Setiap senja, Jalu melihat perahu tanpa awak melintas di Teluk Senja. Perahu itu selalu berhenti di dekat mercusuar tua sebelum menghilang dalam kabut. Para nelayan memilih pulang lebih awal, tetapi Jalu ingin tahu siapa yang mengemudikannya.

Pada malam bulan mati, Jalu mendayung mendekat. Di bangku perahu tergeletak sebuah lentera dan nama ayahnya terukir pada kayu. Ia teringat cerita bahwa ayahnya pernah menyelamatkan awak kapal saat badai, lalu kehilangan perahunya sendiri. Tiba-tiba air di sekelilingnya beriak, padahal angin berhenti.

Jalu menyalakan lentera dan membawanya ke mercusuar. Cahaya perahu itu padam perlahan, sementara sebuah bayangan berdiri di ujung dermaga dan mengangguk. Sejak malam itu, perahu tersebut tidak pernah muncul lagi. Jalu tetap menyalakan lentera di mercusuar setiap senja, sebagai tanda bahwa desanya tidak melupakan mereka yang pernah pulang lewat laut.
STORY,
            ],
        ],
        'Fantasi' => [
            [
                'title' => 'Penjaga Hutan Larangan',
                'synopsis' => 'Saka menemukan bahwa mata air desanya dijaga makhluk hutan yang hanya bisa dilihat oleh orang yang berani mendengar.',
                'content' => <<<'STORY'
Ketika mata air desa mulai mengering, Saka mengikuti jejak kupu-kupu biru ke dalam Hutan Larangan. Di sana ia bertemu seekor burung enggang yang berbicara seperti kakeknya. Burung itu berkata bahwa akar pohon tua sedang terluka karena aliran airnya tertutup batu.

Saka tidak membawa senjata. Ia membawa cangkul kecil dan mengajak warga membersihkan jalur mata air. Saat mereka bekerja, kabut hijau menyelimuti hutan dan suara-suara aneh terdengar dari balik pepohonan. Saka tetap melanjutkan pekerjaannya, meski tangannya gemetar.

Begitu batu terakhir tersingkir, air menyembur kembali. Burung enggang mengepakkan sayap dan berubah menjadi cahaya yang menyebar di antara daun. Sejak itu warga menjaga hutan bersama-sama. Saka tahu sang penjaga tidak pergi; ia hanya menunggu manusia membuktikan bahwa mereka pantas dipercaya.
STORY,
            ],
            [
                'title' => 'Lentera dari Puncak Bromo',
                'synopsis' => 'Alya menemukan lentera ajaib yang menuntunnya melewati kabut Bromo dan membawanya pada rahasia keluarganya.',
                'content' => <<<'STORY'
Kabut turun cepat ketika Alya terpisah dari rombongan di lereng Bromo. Di antara pasir, ia melihat lentera kecil menyala tanpa minyak. Saat diangkat, cahaya lentera membentuk jalan menuju sebuah batu besar yang penuh ukiran.

Dari balik batu muncul seorang penjaga gunung berjubah kelabu. Ia berkata lentera itu milik nenek Alya, yang dahulu membantu para pendaki menemukan jalan pulang. Alya mengira neneknya hanya pandai bercerita, tetapi di gagang lentera terukir nama yang sama.

Penjaga itu meminta Alya memilih: membawa lentera turun atau meninggalkannya agar tetap menuntun orang lain. Alya meletakkannya di dekat jalur setapak. Cahaya lentera menyebar menjadi puluhan kunang-kunang, lalu mengantar Alya kembali ke rombongan. Saat fajar, ia pulang membawa cerita baru dan keberanian untuk menjaga warisan keluarganya.
STORY,
            ],
        ],
        'Komedi' => [
            [
                'title' => 'Grup WA RT 05',
                'synopsis' => 'Satu pesan salah kirim membuat warga satu RT mengira mereka harus menyiapkan pesta rahasia untuk ketua lingkungan.',
                'content' => <<<'STORY'
Pak Darto, ketua RT 05, mengirim pesan ke grup warga: "Besok semua kumpul bawa sapu." Sayangnya, ia bermaksud mengirim pesan itu ke grup kerja bakti, tetapi terkirim ke grup keluarga. Bu Siska membacanya sebagai kode untuk pesta kejutan karena ulang tahun Pak Darto tinggal dua hari lagi.

Dalam waktu singkat, warga membagi tugas. Ada yang membuat kue, ada yang menyewa pengeras suara, dan Pak Joni datang membawa sapu paling besar karena mengira kerja bakti tetap jadi. Saat Pak Darto tiba, semua orang berteriak "Selamat ulang tahun!" padahal ia belum ulang tahun.

Pak Darto tertawa sampai lupa membawa pidato kerja bakti. Mereka akhirnya membersihkan jalan sambil makan kue. Sejak itu setiap pesan penting wajib dibaca dua kali. Grup RT pun punya aturan baru: jika ada kata "sapu", selalu siapkan kue juga.
STORY,
            ],
            [
                'title' => 'Warung Seblak Juara',
                'synopsis' => 'Faris ingin membuktikan dirinya pemberani di warung seblak, tetapi salah memilih tingkat pedas membuat rencananya berantakan.',
                'content' => <<<'STORY'
Faris datang ke warung Bu Yati dengan percaya diri. Ia memesan seblak tingkat sepuluh agar teman-temannya berhenti memanggilnya penakut. Bu Yati sudah tiga kali bertanya apakah ia yakin, tetapi Faris mengangguk sambil bergaya seperti jagoan film.

Suapan pertama membuat matanya berair. Suapan kedua membuat ia meminta es teh, susu, dan kipas angin sekaligus. Teman-temannya tertawa, tetapi Bu Yati segera menyodorkan nasi dan berkata bahwa berani bukan berarti harus memaksakan diri.

Faris menghabiskan seblaknya pelan-pelan dengan bantuan semua orang. Ternyata teman-temannya ikut makan dan saling menukar lauk. Ketika tagihan datang, mereka baru sadar dompet mereka tertinggal. Bu Yati membiarkan mereka mencuci piring. Sejak itu Faris terkenal bukan sebagai raja pedas, melainkan juara cuci piring.
STORY,
            ],
        ],
        'Drama' => [
            [
                'title' => 'Jam Terakhir Pak Sastro',
                'synopsis' => 'Seorang anak perempuan mencoba menyelamatkan toko reparasi jam milik ayahnya sebelum mereka benar-benar kehilangan waktu bersama.',
                'content' => <<<'STORY'
Rini ingin menjual toko jam kecil milik ayahnya, Pak Sastro, karena pelanggan semakin jarang. Pak Sastro menolak. Baginya, setiap jam yang diperbaiki menyimpan cerita seseorang. Mereka bertengkar, lalu berhari-hari hanya berbicara seperlunya.

Suatu sore, seorang pelanggan membawa jam tangan rusak yang pernah dimiliki ibu Rini. Di dalam penutupnya terselip foto keluarga dan catatan singkat: "Pulang sebelum makan malam." Rini teringat betapa sering ayahnya menunggu di meja makan saat ia sibuk bekerja di kota.

Ia mengusulkan toko itu dijadikan ruang kecil untuk belajar memperbaiki barang. Pak Sastro setuju, meski meminta satu syarat: Rini harus makan malam bersamanya setiap Minggu. Jam tua itu kembali berdetak. Bagi Rini, suara itu terdengar seperti kesempatan kedua yang akhirnya mereka berikan satu sama lain.
STORY,
            ],
            [
                'title' => 'Suara Terakhir dari Radio Desa',
                'synopsis' => 'Ilham berencana menutup radio komunitas, tetapi sebuah siaran darurat mengingatkan warga betapa pentingnya suara dari desa sendiri.',
                'content' => <<<'STORY'
Ilham pulang ke desanya setelah lama bekerja di kota. Ia melihat studio radio peninggalan ibunya hampir kosong dan berniat menjual semua peralatannya. Neneknya, yang dahulu menjadi penyiar, meminta satu kesempatan untuk mengudara lagi.

Malam itu hujan besar membuat jaringan telepon mati. Nenek menyalakan pemancar dan mengabarkan jalan yang aman untuk warga. Satu per satu orang menelepon studio, memberi kabar tentang tetangga yang membutuhkan bantuan. Ilham membantu membaca pesan, sementara neneknya memutar lagu lama agar anak-anak tidak takut.

Pagi harinya, warga datang membawa makanan dan menawarkan diri merawat studio. Ilham membatalkan rencana menjualnya. Ia memasang papan baru bertuliskan "Radio Suara Kampung" dan mengajak neneknya siaran setiap akhir pekan. Radio itu tidak lagi menjadi suara terakhir, melainkan awal bagi banyak cerita baru.
STORY,
            ],
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (self::STORIES_BY_CATEGORY as $categoryName => $stories) {
            $category = Category::query()->firstOrCreate(['name' => $categoryName]);
            $novelCount = $category->novels()->count();

            foreach ($stories as $story) {
                if ($story['title'] !== 'Hujan di Malioboro' && $novelCount >= 2) {
                    break;
                }

                $novel = Novel::query()->firstOrCreate(
                    [
                        'category_id' => $category->id,
                        'title' => $story['title'],
                    ],
                    [
                        'author' => 'Tim Cerita NovelKu',
                        'synopsis' => $story['synopsis'],
                        'content' => $story['content'],
                    ],
                );

                if ($story['title'] === 'Hujan di Malioboro') {
                    $novel->update([
                        'author' => 'Tim Cerita NovelKu',
                        'synopsis' => $story['synopsis'],
                        'content' => $story['content'],
                    ]);
                }

                if ($novel->wasRecentlyCreated) {
                    $novelCount++;
                }
            }
        }
    }
}
