<?php
/**
 * Class Auth (Praktikum 11) - memusatkan pemeriksaan status login dan role.
 * Mengasumsikan session sudah dimulai oleh index.php dan helpers/functions.php sudah dimuat.
 * Data login disimpan di $_SESSION["user"] = [id, nama, email, role] (tanpa password/hash).
 */
class Auth
{
    public static function check(): bool
    {
        return isset($_SESSION["user"]) && is_array($_SESSION["user"]);
    }

    public static function user(): ?array
    {
        return self::check() ? $_SESSION["user"] : null;
    }

    public static function hasRole(string $role): bool
    {
        return self::check() && ($_SESSION["user"]["role"] ?? "") === $role;
    }

    /** Menyimpan pengguna ke session setelah login berhasil (ID session diregenerasi). */
    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION["user"] = [
            "id"    => (int)$user["id"],
            "nama"  => $user["nama"],
            "email" => $user["email"],
            "role"  => $user["role"],
        ];
    }

    /** Menghapus data session, cookie session, lalu menghentikan session. */
    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), "", time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            setFlashMessage("error", "Silakan login terlebih dahulu untuk mengakses halaman tersebut.");
            redirect("auth/login");
        }
    }

    public static function requireRole(string $role): void
    {
        self::requireLogin();
        if (!self::hasRole($role)) {
            http_response_code(403);
            while (ob_get_level() > 0) {
                ob_end_clean(); // buang output sebelumnya agar halaman 403 tidak bertumpuk
            }
            include __DIR__ . "/../template/header.php";
            include __DIR__ . "/../template/403.php";
            include __DIR__ . "/../template/footer.php";
            exit;
        }
    }
}
