<?php
include 'koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM tugas ORDER BY deadline ASC");

$total   = mysqli_num_rows($data);
$selesai = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tugas WHERE status='Selesai'"));
$pending = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tugas WHERE status='Pending'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manajemen Tugas Harian</title>

<style>
:root{
    --pink-main:#f472b6;
    --pink-soft:#fce7f3;
    --pink-card:#fff1f7;
    --pink-dark:#db2777;
    --bg:#fdf2f8;
}

*{
    box-sizing:border-box;
}

body{
    margin:0;
    font-family: "Segoe UI", sans-serif;
    background:var(--bg);
    padding:16px;
    color:#333;
}

/* NAVBAR */
nav{
    background:linear-gradient(135deg,var(--pink-main),var(--pink-dark));
    color:white;
    padding:16px;
    border-radius:14px;
    text-align:center;
    margin-bottom:20px;
    box-shadow:0 10px 25px rgba(0,0,0,.1);
}
nav h2{
    margin:0;
}

/* DASHBOARD */
.dashboard{
    display:flex;
    gap:12px;
    flex-wrap:wrap;
    margin-bottom:20px;
}
.card{
    flex:1;
    min-width:140px;
    background:var(--pink-card);
    border-radius:16px;
    padding:16px;
    text-align:center;
    box-shadow:0 6px 15px rgba(0,0,0,.08);
}
.card b{
    font-size:22px;
    color:var(--pink-dark);
}

/* FORM */
form{
    background:white;
    padding:16px;
    border-radius:16px;
    margin-bottom:20px;
    box-shadow:0 6px 15px rgba(0,0,0,.08);
}
input, textarea{
    width:100%;
    padding:10px;
    border-radius:10px;
    border:1px solid #fbcfe8;
    margin-bottom:10px;
}
button{
    background:var(--pink-main);
    color:white;
    border:none;
    padding:10px 16px;
    border-radius:12px;
    cursor:pointer;
    font-weight:bold;
}
button:hover{
    background:var(--pink-dark);
}

/* SEARCH */
#search{
    border-radius:12px;
    border:1px solid #fbcfe8;
    margin-bottom:14px;
}

/* TABLE DESKTOP */
table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:16px;
    overflow:hidden;
    box-shadow:0 6px 15px rgba(0,0,0,.08);
}
th{
    background:var(--pink-soft);
    padding:12px;
}
td{
    padding:12px;
    border-bottom:1px solid #fbcfe8;
}

.status-selesai{
    color:#16a34a;
    font-weight:bold;
}
.status-pending{
    color:#f97316;
    font-weight:bold;
}

/* RESPONSIVE MOBILE */
@media(max-width:768px){
    table, thead, tbody, th, td, tr{
        display:block;
        width:100%;
    }
    thead{display:none;}
    tr{
        background:white;
        margin-bottom:14px;
        border-radius:16px;
        padding:12px;
        box-shadow:0 6px 15px rgba(0,0,0,.08);
    }
    td{
        display:flex;
        justify-content:space-between;
        border:none;
        padding:6px 0;
    }
    td::before{
        content:attr(data-label);
        font-weight:bold;
        color:var(--pink-dark);
    }
}
</style>
</head>

<body>

<nav>
    <h2>🌸 Manajemen Tugas Harian 🌸</h2>
    <small>Atur tugasmu dengan rapi & lucu</small>
</nav>

<div class="dashboard">
    <div class="card">📌 Total<br><b><?= $total ?></b></div>
    <div class="card">✅ Selesai<br><b><?= $selesai ?></b></div>
    <div class="card">⏳ Pending<br><b><?= $pending ?></b></div>
</div>

<form method="POST" action="proses_tugas.php" onsubmit="return validasi()">
    <h3>➕ Tambah Tugas</h3>
    <input type="text" name="judul" id="judul" placeholder="Judul tugas ">
    <textarea name="deskripsi" placeholder="Deskripsi tugas  "></textarea>
    <input type="date" name="deadline">
    <button type="submit" name="tambah">Tambah Tugas</button>
</form>

<input type="text" id="search" placeholder="🔍 Cari tugas..." onkeyup="filterTugas()">

<table id="tabelTugas">
<thead>
<tr>
    <th>Judul</th>
    <th>Deadline</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>
<?php while($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td data-label="Judul"><?= $row['judul']; ?></td>
    <td data-label="Deadline"><?= $row['deadline']; ?></td>
    <td data-label="Status" class="<?= $row['status']=='Selesai'?'status-selesai':'status-pending'; ?>">
        <?= $row['status']; ?>
    </td>
    <td data-label="Aksi">
        <a href="proses_tugas.php?selesai=<?= $row['id']; ?>">✔</a>
        |
        <a href="proses_tugas.php?hapus=<?= $row['id']; ?>" onclick="return confirm('Hapus tugas ini?')">🗑</a>
    </td>
</tr>
<?php } ?>
</tbody>
</table>

<script>
function validasi(){
    let judul=document.getElementById("judul").value;
    if(judul.trim()===""){
        alert("Judul tugas tidak boleh kosong 💖");
        return false;
    }
    return true;
}

function filterTugas(){
    let input=document.getElementById("search").value.toLowerCase();
    let rows=document.querySelectorAll("#tabelTugas tbody tr");
    rows.forEach(row=>{
        row.style.display=row.innerText.toLowerCase().includes(input)?"":"none";
    });
}
</script>

</body>
</html>
