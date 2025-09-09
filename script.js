let dosenList = [];

// Fungsi untuk menampilkan data ke tabel
function renderTable() {
    const tbody = document.querySelector("#tableDosen tbody");
    tbody.innerHTML = "";

    dosenList.forEach((dosen, index) => {
        const row = document.createElement("tr");

        row.innerHTML = `
            <td>${index + 1}</td>
            <td>${dosen.nama}</td>
            <td>${dosen.nip}</td>
            <td>${dosen.mataKuliah}</td>
            <td>
                <button class="edit" onclick="editDosen(${index})">Edit</button>
                <button class="delete" onclick="deleteDosen(${index})">Hapus</button>
            </td>
        `;

        tbody.appendChild(row);
    });
} 

// Fungsi untuk menambahkan dosen
document.getElementById("formDosen").addEventListener("submit", function (e) {
    e.preventDefault();

    const nama = document.getElementById("nama").value.trim();
    const nip = document.getElementById("nip").value.trim();
    const mataKuliah = document.getElementById("mataKuliah").value.trim();

    if (nama && nip && mataKuliah) {
        dosenList.push({ nama, nip, mataKuliah });
        document.getElementById("formDosen").reset();
        renderTable();
    } else {
        alert("Semua field harus diisi!");
    }
});

// Fungsi untuk mengedit dosen
function editDosen(index) {
    const dosen = dosenList[index];
    document.getElementById("nama").value = dosen.nama;
    document.getElementById("nip").value = dosen.nip;
    document.getElementById("mataKuliah").value = dosen.mataKuliah;

    // Hapus data lama dari tabel
    dosenList.splice(index, 1);

    // Tampilkan form dengan data yang sudah diisi
    renderTable();
}

// Fungsi untuk menghapus dosen
function deleteDosen(index) {
    if (confirm("Apakah Anda yakin ingin menghapus data ini?")) {
        dosenList.splice(index, 1);
        renderTable();
    }
}

// Menampilkan data awal
renderTable();