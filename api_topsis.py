from fastapi import FastAPI
from pydantic import BaseModel
import math

app = FastAPI()

# Pengaturan operator Matriks Dominan Discordance (G):
# "le" -> Standar asli ELECTRE (Roy): G = 1 jika D <= threshold_d (direkomendasikan)
# "ge" -> Variasi beberapa buku/modul Indonesia: G = 1 jika D >= threshold_d
G_MODE = "le"
EPS = 1e-12


# Struktur data yang diterima dari Laravel
class ElectreData(BaseModel):
    kriteria: list
    alternatif: list
    matriks_x: dict


@app.post("/hitung-electre")
def hitung(data: ElectreData):
    kriteria = data.kriteria
    alternatif = data.alternatif
    matriks_x = data.matriks_x

    ##### 1. Normalisasi Data (Matriks R) ##################################
    pembagi_raw = {}
    pembagi = {}
    matriks_r_raw = {}
    matriks_r = {}

    # Hitung pembagi setiap kriteria (akar dari jumlah kuadrat) tanpa pembulatan antara
    for k in kriteria:
        k_id = str(k['id'])
        total_kuadrat = sum(float(matriks_x[str(a['id'])][k_id]) ** 2 for a in alternatif)
        denom = math.sqrt(total_kuadrat)
        pembagi_raw[k_id] = denom
        pembagi[k_id] = round(denom, 4)

    # Hitung nilai normalisasi setiap alternatif (R)
    for a in alternatif:
        a_id = str(a['id'])
        matriks_r_raw[a_id] = {}
        matriks_r[a_id] = {}
        for k in kriteria:
            k_id = str(k['id'])
            nilai_x = float(matriks_x[a_id][k_id])
            val_r = (nilai_x / pembagi_raw[k_id]) if pembagi_raw[k_id] != 0 else 0.0
            matriks_r_raw[a_id][k_id] = val_r
            matriks_r[a_id][k_id] = round(val_r, 4)

    ##### 2. Pembobotan pada Matriks Ternormalisasi (Matriks V) ############
    matriks_v_raw = {}
    matriks_v = {}

    for a in alternatif:
        a_id = str(a['id'])
        matriks_v_raw[a_id] = {}
        matriks_v[a_id] = {}
        for k in kriteria:
            k_id = str(k['id'])
            bobot = float(k['bobot'])
            val_v = matriks_r_raw[a_id][k_id] * bobot
            matriks_v_raw[a_id][k_id] = val_v
            matriks_v[a_id][k_id] = round(val_v, 6)

    ##### 3. Menentukan Himpunan & Matriks Concordance (C) #################
    concordance_sets = {}
    matriks_c_raw = {}
    matriks_c = {}

    for a_k in alternatif:
        k_id = str(a_k['id'])
        concordance_sets[k_id] = {}
        matriks_c_raw[k_id] = {}
        matriks_c[k_id] = {}

        for a_l in alternatif:
            l_id = str(a_l['id'])
            if k_id != l_id:
                c_set = []
                for k in kriteria:
                    kr_id = str(k['id'])
                    jenis = str(k.get('jenis', 'benefit')).strip().lower()
                    val_k = matriks_v_raw[k_id][kr_id]
                    val_l = matriks_v_raw[l_id][kr_id]

                    # Syarat masuk himpunan Concordance (dengan toleransi floating-point)
                    if jenis == 'cost':
                        if val_k <= val_l + EPS:
                            c_set.append(kr_id)
                    else:  # benefit
                        if val_k >= val_l - EPS:
                            c_set.append(kr_id)

                concordance_sets[k_id][l_id] = c_set

                # Jumlah bobot dari kriteria yang masuk himpunan Concordance
                c_val = sum(float(k['bobot']) for k in kriteria if str(k['id']) in c_set)
                matriks_c_raw[k_id][l_id] = c_val
                matriks_c[k_id][l_id] = round(c_val, 4)

    ##### 4. Menentukan Himpunan & Matriks Discordance (D) #################
    discordance_sets = {}
    matriks_d_raw = {}
    matriks_d = {}

    for a_k in alternatif:
        k_id = str(a_k['id'])
        discordance_sets[k_id] = {}
        matriks_d_raw[k_id] = {}
        matriks_d[k_id] = {}

        for a_l in alternatif:
            l_id = str(a_l['id'])
            if k_id != l_id:
                # D set = komplemen dari C set
                d_set = [str(k['id']) for k in kriteria if str(k['id']) not in concordance_sets[k_id][l_id]]
                discordance_sets[k_id][l_id] = d_set

                if not d_set:
                    d_val = 0.0
                else:
                    max_d = max(abs(matriks_v_raw[k_id][kr_id] - matriks_v_raw[l_id][kr_id]) for kr_id in d_set)
                    max_all = max(abs(matriks_v_raw[k_id][str(k['id'])] - matriks_v_raw[l_id][str(k['id'])]) for k in kriteria)
                    d_val = (max_d / max_all) if max_all != 0 else 0.0

                matriks_d_raw[k_id][l_id] = d_val
                matriks_d[k_id][l_id] = round(d_val, 4)

    ##### 5. Threshold & Matriks Dominan Concordance (F) / Discordance (G) #
    m = len(alternatif)
    count_pasangan = m * (m - 1)

    sum_c = sum(sum(matriks_c_raw[k].values()) for k in matriks_c_raw)
    sum_d = sum(sum(matriks_d_raw[k].values()) for k in matriks_d_raw)

    threshold_c_raw = (sum_c / count_pasangan) if count_pasangan != 0 else 0.0
    threshold_d_raw = (sum_d / count_pasangan) if count_pasangan != 0 else 0.0

    threshold_c = round(threshold_c_raw, 4)
    threshold_d = round(threshold_d_raw, 4)

    matriks_f = {}
    matriks_g = {}

    for a_k in alternatif:
        k_id = str(a_k['id'])
        matriks_f[k_id] = {}
        matriks_g[k_id] = {}
        for a_l in alternatif:
            l_id = str(a_l['id'])
            if k_id != l_id:
                # F = 1 jika C >= threshold_c
                matriks_f[k_id][l_id] = 1 if matriks_c_raw[k_id][l_id] + EPS >= threshold_c_raw else 0

                # G = 1 sesuai mode (default standar: D <= threshold_d)
                if G_MODE == "le":
                    matriks_g[k_id][l_id] = 1 if matriks_d_raw[k_id][l_id] - EPS <= threshold_d_raw else 0
                else:
                    matriks_g[k_id][l_id] = 1 if matriks_d_raw[k_id][l_id] + EPS >= threshold_d_raw else 0

    ##### 6. Agregat Dominan Matriks (E) ###################################
    matriks_e = {}
    for a_k in alternatif:
        k_id = str(a_k['id'])
        matriks_e[k_id] = {}
        for a_l in alternatif:
            l_id = str(a_l['id'])
            if k_id != l_id:
                matriks_e[k_id][l_id] = matriks_f[k_id][l_id] * matriks_g[k_id][l_id]

    ##### 7. Eliminasi Matriks Less Favorable ##############################
    hasil_akhir = []
    for a in alternatif:
        a_id = str(a['id'])
        skor_dominasi = sum(matriks_e[a_id].values())
        hasil_akhir.append({
            "id": a['id'],
            "nama": a['nama_alternatif'],
            "skor_dominasi": skor_dominasi
        })

    hasil_akhir = sorted(hasil_akhir, key=lambda x: x['skor_dominasi'], reverse=True)

    return {
        "pembagi": pembagi,
        "tahap_1_normalisasi_r": matriks_r,
        "tahap_2_pembobotan_v": matriks_v,
        "tahap_3_matriks_c": matriks_c,
        "tahap_4_matriks_d": matriks_d,
        "tahap_5_threshold": {"c": threshold_c, "d": threshold_d},
        "tahap_5_dominan_f": matriks_f,
        "tahap_5_dominan_g": matriks_g,
        "tahap_6_agregat_e": matriks_e,
        "tahap_7_hasil_akhir": hasil_akhir
    }