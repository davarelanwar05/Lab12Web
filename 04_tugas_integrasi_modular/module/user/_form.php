<?php
/** $withPassword = true pada form tambah (kolom password_hash wajib terisi sejak Praktikum 11). */
function buildUserForm(string $action, string $submit, array $values = [], array $errors = [], bool $withPassword = false): Form
{
    $form = new Form($action, $submit);
    $form->addHidden("csrf_token", getCsrfToken())
         ->addField("nama", "Nama Lengkap", "text", [], ["required" => true])
         ->addField("email", "Email", "email", [], ["required" => true]);
    if ($withPassword) {
        $form->addField("password", "Password", "password", [], ["required" => true, "placeholder" => "minimal 8 karakter"]);
    }
    $form->setValues($values)
         ->setErrors($errors)
         ->setCancel(url("user/index"));
    return $form;
}

/** @return array [data bersih, daftar error] */
function validateUser(array $post, bool $requirePassword = false): array
{
    $errors = [];
    $nama = trim((string)($post["nama"] ?? ""));
    $email = trim((string)($post["email"] ?? ""));

    if ($nama === "") {
        $errors["nama"] = "Nama wajib diisi.";
    } elseif (mb_strlen($nama) > 100) {
        $errors["nama"] = "Nama maksimal 100 karakter.";
    }
    if (!validasiEmail($email)) {
        $errors["email"] = "Email harus berformat valid.";
    }
    if ($requirePassword) {
        $password = (string)($post["password"] ?? "");
        if (strlen($password) < 8) {
            $errors["password"] = "Password minimal 8 karakter.";
        } elseif (strlen($password) > 72) {
            $errors["password"] = "Password maksimal 72 karakter.";
        }
    }
    return [["nama" => $nama, "email" => $email], $errors];
}
