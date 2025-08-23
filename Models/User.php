<?php
class User {
    public function login($email, $senha) {
        if ($email === 'admin@ser.com' && $senha === '123456') {
            $_SESSION['usuario'] = $email;
            return true;
        }
        return false;
    }
}
?>
