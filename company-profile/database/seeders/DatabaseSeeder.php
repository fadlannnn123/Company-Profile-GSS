<?php

namespace Database\Seeders;

use App\Models\User;

use App\Models\Service;
use App\Models\Setting;
use App\Models\VisionMission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::firstOrCreate(
            ['email' => 'admin@globalindo.com'],
            ['name' => 'Administrator', 'password' => Hash::make('password')]
        );

        // Settings
        $settings = [
            'company_name' => 'PT Globalindo Shipping Service',
            'company_tagline_id' => 'Berlabuh dalam Kepercayaan, Berlayar dengan Keyakinan',
            'company_tagline_en' => 'Anchored in Trust, Sailing with Confidence',
            'company_subtitle_id' => 'Mitra Terpercaya Anda',
            'company_subtitle_en' => 'Your Reliable Partner',
            'hero_title' => 'GLOBALINDO SHIPPING SERVICE',
            'hero_image' => '',
            'logo' => '',

            'about_title_id' => 'Tentang Perusahaan',
            'about_title_en' => 'About Company',
            'about_content_id' => 'PT Globalindo Shipping Service adalah perusahaan keagenan kapal (Ship Agency) yang berpengalaman dan terpercaya di Indonesia. Kami menyediakan layanan maritim komprehensif untuk mendukung operasional kapal-kapal domestik dan internasional di seluruh pelabuhan utama Indonesia. Dengan tim profesional yang berdedikasi dan jaringan luas, kami berkomitmen untuk memberikan layanan terbaik kepada seluruh klien kami.',
            'about_content_en' => 'PT Globalindo Shipping Service is an experienced and trusted ship agency company in Indonesia. We provide comprehensive maritime services to support the operations of domestic and international vessels across all major Indonesian ports. With a dedicated team of professionals and an extensive network, we are committed to delivering the best services to all our clients.',
            'about_image' => '',

            'background_title_id' => 'Latar Belakang Perusahaan',
            'background_title_en' => 'Company Background',
            'background_content_id' => 'Didirikan dengan visi menjadi perusahaan shipping agency terdepan di Indonesia, PT Globalindo Shipping Service hadir untuk menjawab kebutuhan industri maritim yang terus berkembang. Industri pelayaran merupakan tulang punggung perdagangan internasional, dan kami memahami pentingnya layanan keagenan kapal yang handal dan profesional. Dengan pengalaman bertahun-tahun di sektor maritim, kami telah membangun reputasi yang kuat sebagai mitra terpercaya bagi pemilik kapal, operator, dan charterer dari seluruh dunia.',
            'background_content_en' => 'Founded with the vision of becoming the leading shipping agency company in Indonesia, PT Globalindo Shipping Service is here to meet the needs of the ever-growing maritime industry. The shipping industry is the backbone of international trade, and we understand the importance of reliable and professional ship agency services. With years of experience in the maritime sector, we have built a strong reputation as a trusted partner for ship owners, operators, and charterers from around the world.',

            'motto_id' => '"Berlabuh dalam Kepercayaan, Berlayar dengan Keyakinan" — Kami percaya bahwa kepercayaan adalah fondasi dari setiap hubungan bisnis yang sukses. Dengan integritas, profesionalisme, dan dedikasi, kami memastikan setiap kapal yang kami layani mendapatkan perhatian dan dukungan terbaik.',
            'motto_en' => '"Anchored in Trust, Sailing with Confidence" — We believe that trust is the foundation of every successful business relationship. With integrity, professionalism, and dedication, we ensure that every vessel we serve receives the best attention and support.',

            'address' => 'Jl. Maritim Raya No. 123, Tanjung Priok, Jakarta Utara 14310, Indonesia',
            'phone' => '+62 21 1234 5678',
            'email' => 'info@globalindoshipping.com',
            'contact_person' => 'Captain Adi Wibowo',
            'contact_phone' => '+62 812 3456 7890',
            'google_maps' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322283!2d106.8195613507864!3d-6.194741395493371!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5d2e764b12d%3A0x3d2ad6e1e0e9bcc8!2sTanjung%20Priok!5e0!3m2!1sen!2sid!4v1621234567890!5m2!1sen!2sid',
            'facebook' => 'https://facebook.com/globalindoshipping',
            'instagram' => 'https://instagram.com/globalindoshipping',
            'linkedin' => 'https://linkedin.com/company/globalindoshipping',
            'twitter' => 'https://twitter.com/globalindoship',

            'meta_title' => 'PT Globalindo Shipping Service - Your Reliable Maritime Partner',
            'meta_description' => 'PT Globalindo Shipping Service provides comprehensive ship agency services, export-import documentation, ship repair, bunkering, crew change, and maritime solutions across Indonesian ports.',
            'meta_image' => '',

            'stats_vessels' => '500',
            'stats_ports' => '35',
            'stats_clients' => '200',
            'stats_years' => '15',

            'services_tagline_en' => 'HUSBANDRY SERVICE IN ALL INDONESIA PORT especially crew change management',
            'services_tagline_id' => 'LAYANAN HUSBANDRY DI SELURUH PELABUHAN INDONESIA khususnya manajemen pergantian kru',
        ];

        foreach ($settings as $key => $value) {
            Setting::create(['key' => $key, 'value' => $value]);
        }



        // Vision
        VisionMission::create([
            'type' => 'vision',
            'content_id' => 'Menjadi perusahaan shipping agency terkemuka dan terpercaya di Indonesia yang diakui secara internasional, dengan memberikan layanan maritim berkualitas tinggi yang mendukung pertumbuhan perdagangan global.',
            'content_en' => 'To become the leading and most trusted shipping agency company in Indonesia, recognized internationally, by providing high-quality maritime services that support the growth of global trade.',
        ]);

        // Missions
        $missions = [
            ['content_id' => 'Menyediakan layanan keagenan kapal yang profesional, efisien, dan terpercaya di seluruh pelabuhan Indonesia.', 'content_en' => 'Provide professional, efficient, and reliable ship agency services across all Indonesian ports.'],
            ['content_id' => 'Membangun hubungan jangka panjang dengan klien berdasarkan kepercayaan, transparansi, dan integritas.', 'content_en' => 'Build long-term relationships with clients based on trust, transparency, and integrity.'],
            ['content_id' => 'Mengembangkan sumber daya manusia yang kompeten dan berdedikasi tinggi di bidang maritim.', 'content_en' => 'Develop competent and highly dedicated human resources in the maritime field.'],
            ['content_id' => 'Menerapkan standar operasional tertinggi dan teknologi modern dalam setiap layanan yang diberikan.', 'content_en' => 'Implement the highest operational standards and modern technology in every service provided.'],
            ['content_id' => 'Berkontribusi positif terhadap perkembangan industri maritim Indonesia.', 'content_en' => 'Contribute positively to the development of the Indonesian maritime industry.'],
        ];

        foreach ($missions as $mission) {
            VisionMission::create(array_merge($mission, ['type' => 'mission']));
        }

        // Services
        $services = [
            [
                'icon' => 'fa-solid fa-ship',
                'title_id' => 'Keagenan Kapal',
                'title_en' => 'Ship Agency',
                'description_id' => 'Menyediakan layanan keagenan kapal yang komprehensif di seluruh pelabuhan utama Indonesia, termasuk pengurusan dokumen, koordinasi dengan otoritas pelabuhan, dan logistik kapal.',
                'description_en' => 'Providing comprehensive ship agency services across all major Indonesian ports, including document handling, coordination with port authorities, and vessel logistics.',
                'sort_order' => 1,
            ],
            [
                'icon' => 'fa-solid fa-boxes-stacked',
                'title_id' => 'Penanganan Kargo',
                'title_en' => 'Cargo Handling',
                'description_id' => 'Layanan penanganan kargo profesional meliputi bongkar muat, pergudangan, dan distribusi barang dengan standar keamanan dan efisiensi tinggi.',
                'description_en' => 'Professional cargo handling services including loading/unloading, warehousing, and goods distribution with high safety and efficiency standards.',
                'sort_order' => 2,
            ],
            [
                'icon' => 'fa-solid fa-gas-pump',
                'title_id' => 'Bunkering',
                'title_en' => 'Bunkering',
                'description_id' => 'Layanan pengisian bahan bakar kapal (bunkering) yang cepat dan aman, dengan koordinasi supplier bahan bakar terpercaya di berbagai pelabuhan.',
                'description_en' => 'Fast and safe ship refueling (bunkering) services, with coordination of trusted fuel suppliers across various ports.',
                'sort_order' => 3,
            ],
            [
                'icon' => 'fa-solid fa-users',
                'title_id' => 'Pergantian Kru',
                'title_en' => 'Crew Change',
                'description_id' => 'Mengatur pergantian kru kapal dengan lancar, termasuk pengurusan imigrasi, transportasi, dan akomodasi kru di pelabuhan Indonesia.',
                'description_en' => 'Arranging smooth crew changes, including immigration processing, transportation, and crew accommodation at Indonesian ports.',
                'sort_order' => 4,
            ],
            [
                'icon' => 'fa-solid fa-screwdriver-wrench',
                'title_id' => 'Perbaikan Kapal',
                'title_en' => 'Ship Repair',
                'description_id' => 'Koordinasi perbaikan dan perawatan kapal dengan galangan kapal dan teknisi berpengalaman untuk memastikan kelayakan operasional kapal.',
                'description_en' => 'Coordinating ship repairs and maintenance with experienced shipyards and technicians to ensure vessel operational readiness.',
                'sort_order' => 5,
            ],
            [
                'icon' => 'fa-solid fa-file-invoice',
                'title_id' => 'Dokumentasi Ekspor-Impor',
                'title_en' => 'Export-Import Documentation',
                'description_id' => 'Pengurusan dokumen ekspor-impor yang lengkap, termasuk clearance bea cukai, sertifikat asal barang, dan dokumen perdagangan internasional.',
                'description_en' => 'Complete export-import document processing, including customs clearance, certificates of origin, and international trade documentation.',
                'sort_order' => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::create(array_merge($service, ['is_active' => true]));
        }
    }
}
