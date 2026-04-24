<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan1 - Data Pengguna</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <h1 class="text-center mb-4">Data Pengguna</h1>

                <!-- Form untuk menambah data -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5>Tambah Data Baru</h5>
                    </div>
                    <div class="card-body">
                        <form id="addUserForm">
                            <div class="row">
                                <div class="col-md-4">
                                    <label for="nama" class="form-label">Nama</label>
                                    <input type="text" class="form-control" id="nama" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="usia" class="form-label">Usia</label>
                                    <input type="number" class="form-control" id="usia" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="noHp" class="form-label">No HP</label>
                                    <input type="tel" class="form-control" id="noHp" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary mt-3">Tambah</button>
                        </form>
                    </div>
                </div>

                <!-- Tabel Data -->
                <div class="card">
                    <div class="card-header">
                        <h5>Daftar Pengguna</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped table-hover" id="userTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>Nama</th>
                                    <th>Usia</th>
                                    <th>No HP</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Rizky</td>
                                    <td>19</td>
                                    <td>089713247765</td>
                                    <td><button class="btn btn-sm btn-danger delete-btn">Hapus</button></td>
                                </tr>
                                <tr>
                                    <td>Brian</td>
                                    <td>20</td>
                                    <td>089432104576</td>
                                    <td><button class="btn btn-sm btn-danger delete-btn">Hapus</button></td>
                                </tr>
                                <tr>
                                    <td>Andi</td>
                                    <td>19</td>
                                    <td>987605553210</td>
                                    <td><button class="btn btn-sm btn-danger delete-btn">Hapus</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <!-- JavaScript untuk interaksi -->
    <script>
        document.getElementById('addUserForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const nama = document.getElementById('nama').value;
            const usia = document.getElementById('usia').value;
            const noHp = document.getElementById('noHp').value;

            const tbody = document.querySelector('#userTable tbody');
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td>${nama}</td>
                <td>${usia}</td>
                <td>${noHp}</td>
                <td><button class="btn btn-sm btn-danger delete-btn">Hapus</button></td>
            `;
            tbody.appendChild(newRow);

            // Reset form
            this.reset();

            // Tambahkan event listener untuk tombol hapus baru
            attachDeleteListeners();
        });

        function attachDeleteListeners() {
            document.querySelectorAll('.delete-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    this.closest('tr').remove();
                });
            });
        }

        // Attach listeners untuk tombol hapus yang sudah ada
        attachDeleteListeners();
    </script>
</body>
</html>