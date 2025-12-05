<?php
session_start();
include '../koneksi.php';

$id_tes_gayabelajar = 2;
$id_siswa = $_SESSION['id_siswa'] ?? null;

if (!$id_siswa) {
    header("Location: ../login.php");
    exit;
}

$localStorageKey = 'testAnswers_gayaBelajar_siswa' . $id_siswa;

if (isset($_POST['submit'])) {

    $tanggal_tes = date('Y-m-d H:i:s');
    $skor_vak = ['V' => 0, 'A' => 0, 'K' => 0];

    mysqli_begin_transaction($koneksi);
    $success = true;

    $q_sesi = "INSERT INTO sesi_tes (id_tes, id_siswa, status, started_at) 
                 VALUES ('$id_tes_gayabelajar', '$id_siswa', 'finished', '$tanggal_tes')";

    if (!mysqli_query($koneksi, $q_sesi)) {
        $success = false;
    }
    $id_sesi = mysqli_insert_id($koneksi);

    if ($id_sesi === 0) {
        mysqli_rollback($koneksi);
        die("Error: Gagal membuat sesi tes baru. " . mysqli_error($koneksi));
    }

    foreach ($_POST as $key => $jawaban_kode) {
        if (strpos($key, 'soal_') === 0 && $jawaban_kode !== '') {
            $id_soal = (int) str_replace('soal_', '', $key);
            $jawaban_kode = mysqli_real_escape_string($koneksi, $jawaban_kode);

            $q_jawaban = "INSERT INTO jawaban_gayabelajar (id_sesi, id_soal, jawaban) 
                          VALUES ($id_sesi, $id_soal, '$jawaban_kode')";

            if (!mysqli_query($koneksi, $q_jawaban)) {
                $success = false;
                break;
            }

            if (isset($skor_vak[$jawaban_kode])) {
                $skor_vak[$jawaban_kode] += 1;
            }
        }
    }

    if ($success) {
        $skor_v = $skor_vak['V'];
        $skor_a = $skor_vak['A'];
        $skor_k = $skor_vak['K'];

        $q_hasil = "INSERT INTO hasil_gayabelajar (id_sesi, id_siswa, tanggal_tes, skor_visual, skor_auditori, skor_kinestetik) 
                    VALUES ($id_sesi, $id_siswa, '$tanggal_tes', $skor_v, $skor_a, $skor_k)";

        if (!mysqli_query($koneksi, $q_hasil)) {
            $success = false;
        }
        $id_hasil = mysqli_insert_id($koneksi);
    }

    if ($success) {
        mysqli_commit($koneksi);
        header("Location: hasil_gayabelajar.php?id_hasil=$id_hasil&cleanup=true");
        exit;
    } else {
        mysqli_rollback($koneksi);
        die("Error: Terjadi kesalahan saat menyimpan jawaban atau hasil. " . mysqli_error($koneksi));
    }
}

$query_soal = mysqli_query($koneksi, "
    SELECT 
        id AS id_soal, pertanyaan, opsi_a, opsi_b, opsi_c
    FROM soal_gaya_belajar
    ORDER BY id ASC
");

$soal_lengkap = [];
while ($row = mysqli_fetch_assoc($query_soal)) {
    $soal_lengkap[] = [
        'id_soal' => $row['id_soal'],
        'pernyataan' => $row['pertanyaan'],
        'opsi' => [
            'A' => ['teks' => $row['opsi_a'], 'value' => 'V'],
            'B' => ['teks' => $row['opsi_b'], 'value' => 'A'],
            'C' => ['teks' => $row['opsi_c'], 'value' => 'K'],
        ]
    ];
}

foreach ($soal_lengkap as &$soal) {
    if (!empty($soal['opsi'])) {
        ksort($soal['opsi']);
    }
}
$all_soal = array_values($soal_lengkap);
$total_soal = count($all_soal);
$total_cards = $total_soal + 1;

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tes Gaya Belajar - SMKN 2 BJM</title>
    <link rel="icon" type="image/png" href="https://epkl.smkn2-bjm.sch.id/vendor/adminlte/dist/img/smkn2.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* ... gaya CSS sama seperti sebelumnya ... */
    </style>
</head>

<body class="min-h-screen p-3 sm:p-5 lg:p-8">
    <div class="max-w-6xl mx-auto bg-white p-4 sm:p-6 lg:p-8 rounded-xl shadow-2xl">
        <form method="POST" id="testForm" class="flex flex-col lg:flex-row gap-6">
            <!-- Sidebar & Peta Soal sama seperti sebelumnya -->
            <div class="lg:w-3/4 order-2 lg:order-2">
                <div id="questionWrapper">
                    <?php $question_number = 1;
                    foreach ($all_soal as $soal_item) { ?>
                        <div id="q-<?= $question_number - 1; ?>"
                            class="question-card <?= $question_number == 1 ? 'active' : ''; ?>">
                            <div class="mb-5">
                                <?= htmlspecialchars($soal_item['pernyataan']); ?>
                            </div>
                            <?php foreach ($soal_item['opsi'] as $label => $option_data) { ?>
                                <label class="answer-label">
                                    <input type="radio" name="soal_<?= $soal_item['id_soal']; ?>"
                                        value="<?= $option_data['value']; ?>" onchange="handleRadioChange(this);" required>
                                    <span class="option-code"><?= $label; ?></span>
                                    <span class="text-wrapper"><?= htmlspecialchars($option_data['teks']); ?></span>
                                </label>
                            <?php } ?>
                            <div class="flex justify-between mt-8">
                                <button type="button" onclick="showQuestion(<?= $question_number - 2; ?>)"
                                    <?= $question_number == 1 ? 'disabled' : ''; ?>>Sebelumnya</button>
                                <button type="button"
                                    onclick="showQuestion(<?= $question_number; ?>)"><?= $question_number == $total_soal ? 'Kirim' : 'Selanjutnya'; ?></button>
                                <button type="submit" name="submit" style="display:none;">Kirim Jawaban</button>
                            </div>
                        </div>
                        <?php $question_number++;
                    } ?>
                </div>
            </div>
        </form>
    </div>

    <script>
        const totalQuestions = <?= $total_soal; ?>;
        const totalCards = <?= $total_cards; ?>;
        let currentQuestionIndex = 0;
        const questionCards = document.querySelectorAll('.question-card');
        const form = document.getElementById('testForm');
        const localStorageKey = '<?= $localStorageKey; ?>';

        function updateRadioVisual(radio) {
            const questionCard = radio.closest('.question-card');
            const labels = questionCard.querySelectorAll('.answer-label');
            labels.forEach(label => label.classList.remove('is-checked'));
            if (radio.checked) radio.closest('.answer-label').classList.add('is-checked');
        }

        function handleRadioChange(radio) {
            if (!radio) return;
            saveAnswer(radio.name.replace('soal_', ''), radio.value);
            updateRadioVisual(radio);
        }

        function saveAnswer(questionId, value) {
            let answers = {};
            try { answers = JSON.parse(localStorage.getItem(localStorageKey)) || {}; } catch (e) { }
            answers[questionId] = value;
            localStorage.setItem(localStorageKey, JSON.stringify(answers));
        }

        function loadAnswers() {
            let answers = {};
            try { answers = JSON.parse(localStorage.getItem(localStorageKey)) || {}; } catch (e) { }
            questionCards.forEach((card, i) => {
                const radios = card.querySelectorAll('input[type="radio"]');
                radios.forEach(radio => {
                    const qid = radio.name.replace('soal_', '');
                    if (answers[qid] && radio.value === answers[qid]) {
                        radio.checked = true;
                        updateRadioVisual(radio);
                    }
                });
            });
        }
        function showQuestion(index) {
            if (index < 0 || index >= questionCards.length) return;
            questionCards.forEach(card => card.classList.remove('active'));
            questionCards[index].classList.add('active');
            currentQuestionIndex = index;
        }
        document.addEventListener('DOMContentLoaded', () => { loadAnswers(); showQuestion(0); });
    </script>
</body>

</html>