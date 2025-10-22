<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Validasi password
    if ($_POST['password'] !== $_POST['confirm_password']) {
        header('Location: register.php?error=Password dan konfirmasi password tidak cocok');
        exit();
    }

    // Cek username sudah ada atau belum
    $check_query = "SELECT * FROM users WHERE username = '$username'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        header('Location: register.php?error=Username sudah digunakan');
        exit();
    }

    // Mulai transaksi
    mysqli_begin_transaction($conn);

    try {
        // Insert ke tabel users
        $insert_user = "INSERT INTO users (username, password, role, jenis_kelamin) 
                        VALUES ('$username', '$password', '$role', '$jenis_kelamin')";
        mysqli_query($conn, $insert_user);

        $user_id = mysqli_insert_id($conn);

        // Insert ke tabel sesuai role
        if ($role == 'guru') {
            $nip = mysqli_real_escape_string($conn, $_POST['nip']);
            $insert_guru = "INSERT INTO guru (user_id, nama, nip, email, no_hp) 
                            VALUES ($user_id, '$nama', '$nip', '$email', '$no_hp')";
            mysqli_query($conn, $insert_guru);
        } else if ($role == 'siswa') {
            $nis = mysqli_real_escape_string($conn, $_POST['nis']);
            $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);
            $insert_siswa = "INSERT INTO siswa (user_id, nama, NIS, kelas, email) 
                            VALUES ($user_id, '$nama', '$nis', '$kelas', '$email')";
            mysqli_query($conn, $insert_siswa);
        }

        // Commit transaksi
        mysqli_commit($conn);

        header('Location: login.php?success=Akun berhasil dibuat. Silakan login.');
        exit();
    } catch (Exception $e) {
        // Rollback jika ada error
        mysqli_rollback($conn);
        header('Location: register.php?error=Terjadi kesalahan. Silakan coba lagi.');
        exit();
    }
} else {
    header('Location: register.php');
    exit();
}
