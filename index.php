<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Dosen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Tambah Dosen</h2>
    <form id="formDosen" action="proses_tambah.php" method="POST" onsubmit="return validateForm()">
        
        <label for="nama">Nama:</label>
        <input type="text" id="nama" name="nama" required 
               pattern="[A-Za-z\s]+" 
               title="Nama hanya boleh huruf dan spasi">

        <label for="nip">NIP:</label>
        <input type="text" id="nip" name="nip" required 
               pattern="[0-9]{8,20}" 
               title="NIP hanya boleh angka minimal 8 digit">

        <label for="mataKuliah">Mata Kuliah:</label>
        <input type="text" id="mataKuliah" name="mataKuliah" required 
               pattern="[A-Za-z\s]+" 
               title="Mata kuliah hanya boleh huruf dan spasi">

        <button type="submit">Tambah</button>
    </form>

    <h2>Data Dosen</h2>
    <table id="tableDosen">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama</th>
                <th>NIP</th>
                <th>Mata Kuliah</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <!-- Data akan ditampilkan di sini -->
        </tbody>
    </table>

    <script src="script.js"></script>
    <script>
    function validateForm() {
        let nama = document.getElementById("nama").value;
        let nip = document.getElementById("nip").value;
        let mk = document.getElementById("mataKuliah").value;

        if (!/^[A-Za-z\s]+$/.test(nama)) {
            alert("Nama hanya boleh huruf dan spasi!");
            return false;
        }
        if (!/^[0-9]{8,20}$/.test(nip)) {
            alert("NIP harus berupa angka minimal 8 digit!");
            return false;
        }
        if (!/^[A-Za-z\s]+$/.test(mk)) {
            alert("Mata kuliah hanya boleh huruf dan spasi!");
            return false;
        }
        return true;
    }
    </script>
</body>
</html>