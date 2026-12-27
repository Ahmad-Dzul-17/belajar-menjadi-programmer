const API = "api/mahasiswa.php";

const tokenInput = document.getElementById("token");
const daftar = document.getElementById("daftarMahasiswa");
const pesan = document.getElementById("pesan");

function headersJSON() {
    return {
        "Content-Type": "application/json",
        "Authorization": "Bearer " + tokenInput.value.trim()
    };
}

async function muatData() {
    try {
        const response = await fetch(API, {
            headers: headersJSON()
        });

        const hasil = await response.json();

        if (!response.ok) {
            pesan.textContent = hasil.pesan;
            return;
        }

        daftar.innerHTML = "";

        hasil.data.forEach((mhs) => {
            const baris = document.createElement("tr");

            const id = document.createElement("td");
            const nama = document.createElement("td");
            const nim = document.createElement("td");
            const email = document.createElement("td");
            const aksi = document.createElement("td");

            id.textContent = mhs.id;
            nama.textContent = mhs.nama;
            nim.textContent = mhs.nim;
            email.textContent = mhs.email;

            const tombolUbah = document.createElement("button");
            tombolUbah.textContent = "Ubah";
            tombolUbah.onclick = () => ubahData(mhs);

            const tombolHapus = document.createElement("button");
            tombolHapus.textContent = "Hapus";
            tombolHapus.onclick = () => hapusData(mhs.id);

            aksi.append(tombolUbah, tombolHapus);

            baris.append(id, nama, nim, email, aksi);
            daftar.appendChild(baris);
        });

        pesan.textContent = "Data berhasil dimuat.";

    } catch (error) {
        pesan.textContent = "Gagal menghubungi server.";
    }
}

document.getElementById("formTambah").addEventListener("submit", async (event) => {
    event.preventDefault();

    const data = {
        nama: document.getElementById("nama").value,
        nim: document.getElementById("nim").value,
        email: document.getElementById("email").value
    };

    try {
        const response = await fetch(API, {
            method: "POST",
            headers: headersJSON(),
            body: JSON.stringify(data)
        });

        const hasil = await response.json();
        pesan.textContent = hasil.pesan;

        if (response.ok) {
            event.target.reset();
            muatData();
        }

    } catch (error) {
        pesan.textContent = "Gagal menghubungi server.";
    }
});

async function ubahData(mhs) {
    const emailBaru = prompt("Masukkan email baru:", mhs.email);

    if (emailBaru === null) return;

    const data = {
        nama: mhs.nama,
        nim: mhs.nim,
        email: emailBaru
    };

    try {
        const response = await fetch(`${API}?id=${mhs.id}`, {
            method: "PUT",
            headers: headersJSON(),
            body: JSON.stringify(data)
        });

        const hasil = await response.json();
        pesan.textContent = hasil.pesan;

        if (response.ok) {
            muatData();
        }

    } catch (error) {
        pesan.textContent = "Gagal menghubungi server.";
    }
}

async function hapusData(id) {
    if (!confirm("Yakin ingin menghapus data ini?")) return;

    try {
        const response = await fetch(`${API}?id=${id}`, {
            method: "DELETE",
            headers: headersJSON()
        });

        const hasil = await response.json();
        pesan.textContent = hasil.pesan;

        if (response.ok) {
            muatData();
        }

    } catch (error) {
        pesan.textContent = "Gagal menghubungi server.";
    }
}

document.getElementById("btnMuat").addEventListener("click", muatData);