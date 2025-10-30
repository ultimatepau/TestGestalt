<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$user = "";
$password = "";
$database = "";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$sql = "SELECT Buku.Title as Book_Name,Rent.Date_Rent, Rent.Date_Return, Customer.Name as Customer_Name FROM `Rent` inner join Customer ON Rent.Customer_id = Customer.Id inner join Buku ON Rent.Book_id = Buku.Id;";
$result = $conn->query($sql);

$sqlBuku = "SELECT * from Buku;";
if (@$_GET['bookcond'] == "never") $sqlBuku = "SELECT b.Id, b.Title, b.author, b.Book_category, b.Price_rent FROM Buku b LEFT JOIN Rent r ON b.Id = r.Book_id WHERE r.Book_id IS NULL;";
if (@$_GET['bookcond'] == "moreless") $sqlBuku = "SELECT * FROM Buku WHERE Price_rent > 2000 AND Price_rent < 6000;";
$resultBuku = $conn->query($sqlBuku);

$sqlCust = "SELECT * from Customer;";
$resultCust = $conn->query($sqlCust);

$sqlCustLoyal = "SELECT c.Name, c.identity_card_number, c.address, count(c.Id) as jumlah_sewa from Customer c RIGHT JOIN Rent on c.Id = Rent.Customer_id GROUP by c.Id " . (@$_GET['rentcond'] == 'loyal' ? "HAVING jumlah_sewa >= 10 ORDER BY jumlah_sewa DESC" : "") . ";";
$resultCustLoyal = $conn->query($sqlCustLoyal);

$noCond = !isset($_GET['bookcond']) && !isset($_GET['rentcond']);
?>


<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Tabel Peminjaman Buku</title>
        
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
        
        <style>
            body {
                background-color: #f8f9fa;
                padding-top: 40px;
                padding-bottom: 40px;
            }
            
            .container {
                background-color: white;
                border-radius: 10px;
                box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
                padding: 30px;
            }
            
            h1 {
                color: #333;
                margin-bottom: 30px;
                text-align: center;
                font-weight: 600;
            }
            
            .table {
                margin-top: 20px;
            }
            
            .table tbody tr:hover {
                background-color: #f1f3f5;
            }
        </style>
    </head>
    <body>
        <div class="container">       
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link <?= $noCond ? 'active' : '' ?>" id="peminjaman-tab" data-toggle="tab" href="#peminjaman" role="tab" aria-controls="peminjaman" aria-selected="true">
                        Data Sewa
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= isset($_GET['bookcond']) ? 'active' : '' ?>" id="buku-tab" data-toggle="tab" href="#buku" role="tab" aria-controls="buku" aria-selected="false">
                        Data Buku
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="pelanggan-tab" data-toggle="tab" href="#pelanggan" role="tab" aria-controls="pelanggan" aria-selected="false">
                        Data Pelanggan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link  <?= isset($_GET['rentcond']) ? 'active' : '' ?>" id="pelanggan-loyal-tab" data-toggle="tab" href="#pelanggan-loyal" role="tab" aria-controls="pelanggan-loyal" aria-selected="false">
                        Data Riwayat Sewa
                    </a>
                </li>
            </ul>
            
            <div class="tab-content" id="myTabContent">
                <!-- Tab Peminjaman -->
                <div class="tab-pane fade show <?= $noCond ? 'active' : '' ?>" id="peminjaman" role="tabpanel" aria-labelledby="peminjaman-tab">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Buku</th>
                                    <th>Nama Customer</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Tanggal Kembali</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $i = 1;
                                    if ($result->num_rows > 0) { 
                                        while ($row = $result->fetch_assoc()) {
                                ?>
                                    <tr>
                                        <td><?= $i?></td>
                                        <td><?= $row['Book_Name']?></td>
                                        <td><?= $row['Customer_Name']?></td>
                                        <td><?= $row['Date_Rent']?></td>
                                        <td><?= $row['Date_Return']?></td>
                                    </tr>
                                <?php
                                        $i++;
                                    } 
                                } 
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Tab Data Buku -->
                <div class="tab-pane fade show <?= isset($_GET['bookcond']) ? 'active' : '' ?>" id="buku" role="tabpanel" aria-labelledby="buku-tab">
                    <div class="btn-group" style="margin-top:20px;" role="group" aria-label="Basic example">
                        <a href="?bookcond=all" type="button" class="btn <?= !isset($_GET['bookcond']) || @$_GET['bookcond'] == 'all' ? 'btn-primary' : 'btn-secondary' ?>">
                            Semua
                        </a>
                        <a href="?bookcond=never" type="button" class="btn <?= @$_GET['bookcond'] == 'never' ? 'btn-primary' : 'btn-secondary' ?>">
                            Yang tidak pernah dipinjam
                        </a>
                        <a href="?bookcond=moreless" type="button" class="btn <?= @$_GET['bookcond'] == 'moreless' ? 'btn-primary' : 'btn-secondary' ?>">
                            Harga Sewa > 2000 dan < 6000
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul</th>
                                    <th>Penulis</th>
                                    <th>Harga Sewa</th>
                                    <th>Kategori</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $i = 1;
                                    if ($resultBuku->num_rows > 0) { 
                                        while ($row = $resultBuku->fetch_assoc()) {
                                ?>
                                    <tr>
                                        <td><?= $i?></td>
                                        <td><?= $row['Title']?></td>
                                        <td><?= $row['author']?></td>
                                        <td><?= $row['Price_rent']?></td>
                                        <td><?= $row['Book_category']?></td>
                                    </tr>
                                <?php
                                        $i++;
                                    } 
                                } 
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tab Data Pelanggan -->
                <div class="tab-pane fade" id="pelanggan" role="tabpanel" aria-labelledby="pelanggan-tab">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>No KTP</th>
                                    <th>Alamat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $i = 1;
                                    if ($resultCust->num_rows > 0) { 
                                        while ($row = $resultCust->fetch_assoc()) {
                                ?>
                                    <tr>
                                        <td><?= $i?></td>
                                        <td><?= $row['Name']?></td>
                                        <td><?= $row['identity_card_number']?></td>
                                        <td><?= $row['address']?></td>
                                    </tr>
                                <?php
                                        $i++;
                                    } 
                                } 
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tab Data Pelanggan > 10x pinjam -->
                <div class="tab-pane fade show <?= isset($_GET['rentcond']) ? 'active' : '' ?>" id="pelanggan-loyal" role="tabpanel" aria-labelledby="pelanggan-loyal-tab">
                    <div class="btn-group" style="margin-top:20px;" role="group" aria-label="Basic example">
                        <a href="?rentcond=all" type="button" class="btn <?= !isset($_GET['rentcond']) || @$_GET['rentcond'] == 'all' ? 'btn-primary' : 'btn-secondary' ?>">
                            Semua
                        </a>
                        <a href="?rentcond=loyal" type="button" class="btn <?= @$_GET['rentcond'] == 'loyal' ? 'btn-primary' : 'btn-secondary' ?>">
                            Lebih dari 10x sewa
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>No KTP</th>
                                    <th>Alamat</th>
                                    <th>Jumlah Pinjaman</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $i = 1;
                                    if ($resultCustLoyal->num_rows > 0) { 
                                        while ($row = $resultCustLoyal->fetch_assoc()) {
                                ?>
                                    <tr>
                                        <td><?= $i?></td>
                                        <td><?= $row['Name']?></td>
                                        <td><?= $row['identity_card_number']?></td>
                                        <td><?= $row['address']?></td>
                                        <td><?= $row['jumlah_sewa']?></td>
                                    </tr>
                                <?php
                                        $i++;
                                    } 
                                } 
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Bootstrap 4 JS dan dependencies -->
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js" integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+" crossorigin="anonymous"></script>
    </body>
</html>
