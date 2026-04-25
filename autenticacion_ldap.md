# Autenticación LDAP - FitPower

## 1. Explicación de autenticación LDAP

LDAP (Lightweight Directory Access Protocol) es un protocolo que permite consultar y administrar información dentro de un directorio, como usuarios y recursos de una organización.

Este mecanismo facilita la validación de credenciales (usuario y contraseña) a través de un servidor centralizado, evitando que cada aplicación tenga que gestionar autenticaciones de manera independiente.

### Funcionamiento
- El usuario ingresa sus datos de acceso
- La aplicación se conecta al servidor LDAP
- Se busca el usuario dentro del directorio
- Se intenta la autenticación mediante ldap_bind
- Si las credenciales coinciden, se concede el acceso

---

## 2. Flujo de autenticación

El proceso de autenticación se desarrolla de la siguiente manera:

1. El usuario introduce su usuario y contraseña en el formulario web
2. PHP recibe la información mediante el método POST
3. Se establece una conexión con el servidor LDAP
4. Se construye el DN (Distinguished Name) del usuario
5. Se intenta la autenticación usando ldap_bind
6. Resultado:
   - Acceso permitido si los datos son correctos
   - Acceso denegado si las credenciales son inválidas

---

## 3. Código PHP
<?php
$ldapconn = ldap_connect("ldap://localhost");

if (!$ldapconn) {
    die("No se pudo conectar al servidor LDAP");
}

ldap_set_option($ldapconn, LDAP_OPT_PROTOCOL_VERSION, 3);

$user = $_POST['user'];
$pass = $_POST['pass'];

$dominio = "dc=fitpower,dc=com";

// Validación en múltiples OU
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

if ($autenticado) {
    echo "Login exitoso<br>";
    echo "Usuario: $user<br>";
    echo "Área: $ou_encontrada";
} else {
    echo "Login fallido";
}
?>


### index.php

```html
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login LDAP - FitPower</title>
</head>
<body>

<h2>Login LDAP - FitPower</h2>

<form action="login.php" method="POST">
    <label>Usuario:</label><br>
    <input type="text" name="user" required><br><br>

    <label>Contraseña:</label><br>
    <input type="password" name="pass" required><br><br>

    <button type="submit">Ingresar</button>
</form>

</body>
</html>
Evidencias

Se realizaron las siguientes pruebas para validar el funcionamiento del sistema:

Autenticación exitosa con usuario de Calidad (qa1)
Autenticación exitosa con usuario de Marketing (mkt1)
Intento de acceso con contraseña incorrecta (login fallido)

Se comprobó que el sistema permite autenticación en múltiples unidades organizativas:

ou=Calidad
ou=Marketing
5. Extensión (Múltiples OU)

El sistema fue adaptado para soportar autenticación en más de una unidad organizativa.

Se implementó un arreglo con varias OU y se utilizó un ciclo foreach que recorre cada una, construyendo dinámicamente el DN del usuario y validando las credenciales con ldap_bind.

Esto permite autenticar usuarios pertenecientes a diferentes áreas dentro del mismo directorio LDAP.
