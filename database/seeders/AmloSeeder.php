<?php

namespace Database\Seeders;

use App\Models\JobCategory;
use App\Models\JobCategoryTask;
use App\Models\Officer;
use App\Models\Task;
use App\Models\Wilayah;
use Illuminate\Database\Seeder;

class AmloSeeder extends Seeder
{
    public function run(): void
    {
        $tasks = [
            ['name'=>'Alert STR Daily','kategori'=>'A','periode'=>'Harian','tag'=>'harian','source'=>'Link Alert STR','target'=>'Jumlah alert sesuai target UKO','due_label'=>'H+3 sejak alert muncul','progress'=>75,'status'=>'active','keterangan'=>'Target 300 | Realisasi 225 | Sisa 75'],
            ['name'=>'Alert STR Monthly','kategori'=>'A','periode'=>'Bulanan','tag'=>'bulanan','source'=>'Link Alert STR','target'=>'Target 50 alert bulanan','due_label'=>'H+1 bulan sejak munculnya alert','progress'=>60,'status'=>'active','keterangan'=>'Target 50 | Realisasi 30 | Sisa 20'],
            ['name'=>'STR Proaktif','kategori'=>'A','periode'=>'Bulanan','tag'=>'bulanan','source'=>'Inputan AMLO','target'=>'Jumlah laporan STR proaktif','due_label'=>'Cut off akhir bulan','progress'=>40,'status'=>'active','keterangan'=>'Laporan + attachment bukti lapor'],
            ['name'=>'Bad Data BO (Harian & Bulanan)','kategori'=>'J','periode'=>'Harian','tag'=>'harian','source'=>'Report Bad Data BO','target'=>'Sesuai data report BO','due_label'=>'Dibagi sistem (target harian)','progress'=>90,'status'=>'active','keterangan'=>'Target Harian: 45 | Realisasi: 40 | Target Bulanan: 900'],
            ['name'=>'Bad Data AML CTR IFTI','kategori'=>'J','periode'=>'Bulanan','tag'=>'bulanan','source'=>'Upload/report bad data CTR IFTI','target'=>'Sesuai data target + report','due_label'=>'H+3 running ulang cek update','progress'=>55,'status'=>'active','keterangan'=>'Target Maret: 1000 | Realisasi: 550'],
            ['name'=>'PEP Target','kategori'=>'K','periode'=>'Harian','tag'=>'harian','source'=>'Data PEP yang belum/sudah TL','target'=>'H+5 hari kerja sejak pemadanan PEP','due_label'=>'H+5 hari kerja','progress'=>85,'status'=>'active','keterangan'=>'Target Harian | Berapa PEP pending/selesai'],
            ['name'=>'E-Learning Target','kategori'=>'H','periode'=>'6 Bulanan','tag'=>'semesteran','source'=>'Input PSA + Progress E-Learning','target'=>'Seluruh pekerja TL sesuai target waktu','due_label'=>'Tgl 10 April & Oktober','progress'=>30,'status'=>'active','keterangan'=>'List PN | Nama E-Learning | UKO | Status | Nilai','kanpus_feedback'=>'Harap ditingkatkan, masih 30%'],
            ['name'=>'Sosialisasi AML CFT CPF','kategori'=>'H','periode'=>'6 Bulanan','tag'=>'semesteran','source'=>'Inputan AMLO','target'=>'Min 1x sosialisasi per UKO binaaan','due_label'=>'Tgl 10 April & Oktober','progress'=>65,'status'=>'active','keterangan'=>'Online atau offline per UKO binaaan'],
            ['name'=>'Tindak Lanjut RBA Bankwide','kategori'=>'C','periode'=>'Triwulan','tag'=>'triwulan','source'=>'Enterprise Risk','target'=>'Action plan sesuai ketentuan','due_label'=>'Per tenggat aksi','progress'=>50,'status'=>'active','keterangan'=>'Monitoring RBA medium/high risk UKO'],
            ['name'=>'RFI Remittance','kategori'=>'G','periode'=>'Adhoc','tag'=>'adhoc','source'=>'List request dari Kanpus','target'=>'H+5 sejak tanggal input','due_label'=>'H+5 sejak input','progress'=>100,'status'=>'done','keterangan'=>'Format: CIF, Norek, Nama, Concern, Source, Due Date, UKO, RO','feedback'=>'Sudah lengkap dan tepat waktu','kanpus_feedback'=>'Lengkap'],
            ['name'=>'Report Progress AML CFT CPF','kategori'=>'H','periode'=>'Triwulan','tag'=>'triwulan','source'=>'Inputan','target'=>'Laporan + attach','due_label'=>'Tgl 10 Apr, Jul, Okt, Jan','progress'=>0,'status'=>'pending','keterangan'=>'Reminder: Laporan belum disubmit'],
            ['name'=>'Adhoc EDD','kategori'=>'G','periode'=>'Adhoc','tag'=>'adhoc','source'=>'List request dari Kanpus','target'=>'H+5 sejak tanggal input','due_label'=>'H+5 sejak input','progress'=>20,'status'=>'active','keterangan'=>'Format: CIF, Norek, Nama, Concern, Source, Due Date, UKO, RO'],
            ['name'=>'Pendampingan AML','kategori'=>'B','periode'=>'Adhoc','tag'=>'adhoc','source'=>'List request Kanpus','target'=>'H-1 sebelum tanggal kunjungan','due_label'=>'H-1 sebelum kunjungan','progress'=>100,'status'=>'done','keterangan'=>'Kegiatan: Kunjungan UKO | Dokumen pendukung terlampir','feedback'=>'Sudah dilaksanakan dengan baik'],
        ];

        foreach ($tasks as $t) {
            Task::create($t);
        }

        $officers = [
            ['name'=>'Ahmad Nugroho','initial'=>'AN','uko'=>'Kanwil Jawa Tengah','color'=>'#1b8f9e'],
            ['name'=>'Budi Santoso','initial'=>'BS','uko'=>'Kanwil DKI Jakarta','color'=>'#c8a84b'],
            ['name'=>'Citra Dewi','initial'=>'CD','uko'=>'Kanwil Jawa Barat','color'=>'#2ecc71'],
            ['name'=>'Dian Pratama','initial'=>'DP','uko'=>'Kanwil Jawa Timur','color'=>'#e05252'],
            ['name'=>'Eka Fitriani','initial'=>'EF','uko'=>'Kanwil Sumatera Utara','color'=>'#bb8dd8'],
            ['name'=>'Fajar Rahman','initial'=>'FR','uko'=>'Kanwil Sulawesi','color'=>'#3498db'],
        ];

        foreach ($officers as $o) {
            Officer::create($o);
        }

        $wilayahs = [
            ['code'=>'KW01','name'=>'Kanwil DKI Jakarta','amlo'=>3,'exceed'=>2,'good'=>1,'below'=>0,'str_alert'=>92,'pep'=>88,'bad_data'=>75],
            ['code'=>'KW02','name'=>'Kanwil Jawa Barat','amlo'=>2,'exceed'=>1,'good'=>1,'below'=>0,'str_alert'=>78,'pep'=>95,'bad_data'=>82],
            ['code'=>'KW03','name'=>'Kanwil Jawa Tengah','amlo'=>2,'exceed'=>2,'good'=>0,'below'=>0,'str_alert'=>95,'pep'=>91,'bad_data'=>90],
            ['code'=>'KW04','name'=>'Kanwil Jawa Timur','amlo'=>3,'exceed'=>0,'good'=>2,'below'=>1,'str_alert'=>61,'pep'=>70,'bad_data'=>55],
            ['code'=>'KW05','name'=>'Kanwil Sumatera Utara','amlo'=>2,'exceed'=>1,'good'=>1,'below'=>0,'str_alert'=>80,'pep'=>85,'bad_data'=>78],
            ['code'=>'KW06','name'=>'Kanwil Sulawesi','amlo'=>2,'exceed'=>2,'good'=>0,'below'=>0,'str_alert'=>97,'pep'=>93,'bad_data'=>88],
            ['code'=>'KW07','name'=>'Kanwil Kalimantan','amlo'=>1,'exceed'=>0,'good'=>1,'below'=>0,'str_alert'=>72,'pep'=>68,'bad_data'=>65],
            ['code'=>'KW08','name'=>'Kanwil Bali & NT','amlo'=>1,'exceed'=>1,'good'=>0,'below'=>0,'str_alert'=>88,'pep'=>90,'bad_data'=>83],
        ];

        foreach ($wilayahs as $w) {
            Wilayah::create($w);
        }

        $categories = [
            ['code'=>'A','name'=>'STR Proaktif','count'=>9,'tasks'=>['Koordinasi & analisa STR dari UKO','Submit STR via GoAML','Monitoring periodik STR','Dokumentasi arsip STR','Inisiasi pelaporan STR Online','Approval STR sesuai kewenangan','Verifikasi kelengkapan data mandatory','Pemantauan via aplikasi STR','Penegakan kepatuhan SLA']],
            ['code'=>'B','name'=>'Alert pada Sistem AML','count'=>4,'tasks'=>['Koordinasi dengan Pinca/UB Leader','Analisis profil & transaksi','Tindak lanjut alert dengan kanca','Dokumentasi hasil resolusi alert']],
            ['code'=>'C','name'=>'Tindak Lanjut Enterprise Risk','count'=>4,'tasks'=>['Monitoring RBA unit kerja binaaan','TL aksi kanca medium/high risk','Monitoring sosialisasi RBA APU PPT','Laporan konsolidasi tindak lanjut']],
            ['code'=>'D','name'=>'Monitoring Data WIC','count'=>2,'tasks'=>['Monitoring kelengkapan data WIC','Koordinasi pengisian database WIC']],
            ['code'=>'E','name'=>'Monitoring Data BO','count'=>3,'tasks'=>['Monitoring catatan Beneficial Owner','Koordinasi eskalasi isu sistem BO','Tindak lanjut temuan monitoring BO']],
            ['code'=>'F','name'=>'Pelaporan APU PPT','count'=>2,'tasks'=>['Analisa eskalasi transaksi mencurigakan','Koordinasi tindak lanjut PPATK/Apgakum']],
            ['code'=>'G','name'=>'EDD Nasabah High Risk','count'=>3,'tasks'=>['Monitoring CDD Remittance/Money Changer','Verifikasi laporan indikasi TPPU','Monitoring risiko transaksi remittance']],
            ['code'=>'H','name'=>'Pelaporan Program APU PPT PPPSPM','count'=>3,'tasks'=>['Penyusunan laporan implementasi','Koordinasi pengumpulan data kanca','Internalisasi/pelatihan APU PPT']],
            ['code'=>'I','name'=>'Penundaan & Penghentian Transaksi','count'=>8,'tasks'=>['Pastikan pelaksanaan penundaan transaksi','Pastikan penghentian atas instruksi PPATK','Penyusunan berita acara','EDD melalui pengkinian data','Kelengkapan dokumen AR01/02','Penatakerjakan dokumen','Tindak lanjut H+5','Pelaporan STR hasil penundaan']],
            ['code'=>'J','name'=>'Monitoring Kualitas Data','count'=>4,'tasks'=>['Bad data eksisting: volume & remediasi','Bad data nasabah baru','Progress pengkinian data %','Dokumen konfirmasi pengkinian']],
            ['code'=>'K','name'=>'Pemadanan PEP PPATK','count'=>5,'tasks'=>['TL 100% pemadanan PEP','Input EDD ke sistem NDS','Dokumentasi hasil EDD PEP','Analisis pekerjaan & keluarga PEP','Konfirmasi jabatan PEP']],
        ];

        foreach ($categories as $cat) {
            $tasks = $cat['tasks'];
            unset($cat['tasks']);
            $category = JobCategory::create($cat);
            foreach ($tasks as $desc) {
                JobCategoryTask::create(['job_category_id'=>$category->id,'description'=>$desc]);
            }
        }
    }
}
