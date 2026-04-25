<?php
$ldapconn = ldap_connect("ldap://localhost");

if (!$ldapconn) {
    die("No se pudo conectar al servidor LDAP");
}

ldap_set_option($ldapconn, LDAP_OPT_PROTOCOL_VERSION, 3);

$user = $_POST['user'];
$pass = $_POST['pass'];

$dominio = "dc=fitpower,dc=com";

// OU que vas a validar (ajustadas a tu caso)
$ous = ["ou=Calidad", "ou=Marketing"];

$autenticado = false;
$ou_encontrada = "";

foreach ($ous as $ou) {

    $dn = "uid=$user,$ou,$dominio";

    if (@ldap_bind($ldapconn, $dn, $pass)) {
        $autenticado = true;
        $ou_encontrada = $ou;
        break;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Resultado Login</title>
</head>
<body>

<?php
if ($autenticado) {
    echo "<h2>Autenticación exitosa</h2>";
    echo "<p>Usuario: $user</p>";

    if ($ou_encontrada == "ou=Calidad") {
        echo "<p>Área: Calidad</p>";
    } else if ($ou_encontrada == "ou=Marketing") {
        echo "<p>Área: Marketing</p>";
    }

} else {
    echo "<h2 style='color:red;'>Autenticación fallida</h2>";
}
?>

</body>
</html>
