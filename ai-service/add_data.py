import json
import os

data_path = 'data/training_data.json'
with open(data_path, 'r', encoding='utf-8') as f:
    data = json.load(f)

# Menambahkan kalimat pengaduan khas bahasa daerah / lokalisasi Banjarmasin
new_data = [
    {"teks": "Jalan di pal 7 berlubang ganal, amun ujan calap tarus", "kategori": "Infrastruktur", "sentimen": "Negatif", "urgensi": "Perlu Perhatian"},
    {"teks": "Tolong paman ledeng, banyu PDAM di kayutangi mati 2 hari dah", "kategori": "Kesehatan", "sentimen": "Negatif", "urgensi": "Darurat"},
    {"teks": "Lampu jalan di simpang gatot mati, bahaya banar malam hari amun bulik begawi", "kategori": "Infrastruktur", "sentimen": "Negatif", "urgensi": "Darurat"},
    {"teks": "Banyak urang bungul mambuang sampah sembarangan di bantaran sungai martapura lantam bau nya", "kategori": "Lingkungan", "sentimen": "Negatif", "urgensi": "Perlu Perhatian"},
    {"teks": "Mantap banar pa wali, jalan sungai andai sudah mulus aspalnya kdd lubang lagi", "kategori": "Infrastruktur", "sentimen": "Positif", "urgensi": "Normal"},
    {"teks": "Kemacetan di kayu tangi amun sore bikin stress, tolong ditertibkan parkir liar warung tuh", "kategori": "Transportasi", "sentimen": "Negatif", "urgensi": "Perlu Perhatian"},
    {"teks": "Kada kawa guring nyenyak, tetangga nyetel house musik tarus di pos kamling tiap malam jumat", "kategori": "Keamanan", "sentimen": "Negatif", "urgensi": "Perlu Perhatian"},
    {"teks": "KTP ulun kada tuntung-tuntung diurus di Dukcapil, lawas banar antriannya calo bejibun", "kategori": "Pelayanan Publik", "sentimen": "Negatif", "urgensi": "Perlu Perhatian"},
    {"teks": "Apresiasi gasan Damkar BPK Banjarmasin nang capat banar datang pas kebakaran di pekauman", "kategori": "Keamanan", "sentimen": "Positif", "urgensi": "Normal"},
    {"teks": "Harap ditertibkan penjual pentol paman cilok di muka sakolahan nang maulah jalanan sasak", "kategori": "Ekonomi", "sentimen": "Negatif", "urgensi": "Normal"}
]

data.extend(new_data)

with open(data_path, 'w', encoding='utf-8') as f:
    json.dump(data, f, indent=4, ensure_ascii=False)

print(f"Berhasil menambahkan {len(new_data)} data baru khas Banjarmasin! Total data latih sekarang: {len(data)}")
