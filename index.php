<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <script src="https://kit.fontawesome.com/b72bff4de2.js" crossorigin="anonymous"></script>
  <link href="css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <script src="js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  <title>belajar CRUD</title>
</head>
<body>

  <nav class="navbar navbar-light bg-light">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">
        Belajar CRUD
      </a>
    </div>
  </nav>

  <!-- Judul -->
  <div class="container-fluid">

    <h1 class="mt-4">CRUD H1</h1>
    <h3>
      DATA CRUD
      <small class="text-muted">Create, Read, Update, Delete</small>
    </h3>
    <button type="button" class="btn btn-primary mb-3 mt-4">
      <i class="fa-solid fa-plus"></i>
      Tambah Data
    </button>

    <div class="table-responsive">
      <table class="table table-bordered table-hover">
        <!--Head-->
        <thead>
          <tr>
            <th>
              <center>No.</center>
            </th>
            <th>NISN</th>
            <th>Nama</th>
            <th>Jenis Kelamin</th>
            <th>Foto Siswa</th>
            <th>Alamat</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <!--Body-->
        <tbody>
          <tr>
            <td>
              <center>1.</center>
            </td>
            <td>531424016</td>
            <td>Ikhsan</td>
            <td>Laki-laki</td>
            <td>
              <img src="img/img1.jpg" style="width: 150px;" />
          </td>
          <td>Jl. Siduan</td>
          <td>
            <button type="button" class="btn btn-success btn-sm">
              <i class="fa-solid fa-pencil"></i>
            </button>
            <button type="button" class="btn btn-danger btn-sm">
              <i class="fa-solid fa-trash"></i>
            </button>
          </td>
        </tr>
      </tbody>

    </table>
  </div>

</div>



</body>
</html>