import pandas as pd

# Load dataset
kaggle = pd.read_csv('StudentsPerformance.csv')
uci_mat = pd.read_csv('student-mat.csv')
uci_por = pd.read_csv('student-por.csv')

# Samakan kolom uci agar mirip dengan kaggle
uci_mat.rename(columns={'G3': 'final_grade'}, inplace=True)
uci_por.rename(columns={'G3': 'final_grade'}, inplace=True)

# Tambahkan kolom kosong supaya tidak error
for df in [uci_mat, uci_por]:
    df['math score'] = df.get('math score', 0)
    df['reading score'] = df.get('reading score', 0)
    df['writing score'] = df.get('writing score', 0)
    df['interest'] = 'umum'  # default interest

# Gabungkan data **tanpa mendel**
combined = pd.concat([kaggle, uci_mat, uci_por], ignore_index=True)

# Sistem pakar
def rekomendasi(math, reading, writing, interest):
    if math > 80 and interest == 'sains':
        return 'Teknik / Informatika'
    elif writing > 80 and interest == 'bahasa':
        return 'Komunikasi / Sastra'
    elif interest == 'seni':
        return 'Desain / DKV'
    else:
        return 'Umum / Manajemen'

# Terapkan ke dataset
combined['Rekomendasi Jurusan'] = combined.apply(
    lambda row: rekomendasi(
        row.get('math score', 0),
        row.get('reading score', 0),
        row.get('writing score', 0),
        row.get('interest', 'umum')
    ),
    axis=1
)

# Simpan file akhir
combined.to_csv('combined_dataset_with_recommendations.csv', index=False)

print("✅ Sukses! Dataset sudah digabung dan diberi rekomendasi.")
