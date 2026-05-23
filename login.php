<?php
// -------------------------------------------------------
// login.php — Autenticació LDAP amb uid
// -------------------------------------------------------

// Configuració del servidor LDAP
$ldap_host    = 'ldap://127.0.0.1';
$ldap_port    = 389;
$ldap_base_dn = 'dc=Liz,dc=cat';

// Recollim les dades del formulari
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// Validació: camps no buits
if (empty($username) || empty($password)) {
    header('Location: error.html');
    exit;
}

// Connexió al servidor LDAP
$ldap_conn = ldap_connect($ldap_host, $ldap_port);

if ($ldap_conn) {
    // Opcions de connexió
    ldap_set_option($ldap_conn, LDAP_OPT_PROTOCOL_VERSION, 3);
    ldap_set_option($ldap_conn, LDAP_OPT_REFERRALS, 0);

    // Provem el bind a les dues OUs
    $ous = ['ou=professors', 'ou=alumnes'];
    $autenticat  = false;
    $nom_complet = '';

    foreach ($ous as $ou) {
        //  uid= en lloc de cn=
        $dn = 'uid=' . $username . ',' . $ou . ',' . $ldap_base_dn;

        $ldap_bind = @ldap_bind($ldap_conn, $dn, $password);

        if ($ldap_bind) {
            $autenticat = true;

            // Busquem per uid=
            $resultat    = ldap_search($ldap_conn, $ou . ',' . $ldap_base_dn,
                                       '(uid=' . $username . ')', ['cn']);
            $entrada     = ldap_get_entries($ldap_conn, $resultat);
            $nom_complet = $entrada[0]['cn'][0] ?? $username;
            break;
        }
    }

    ldap_close($ldap_conn);

    if ($autenticat) {
        session_start();
        $_SESSION['usuari']      = $username;
        $_SESSION['nom_complet'] = $nom_complet;
        $_SESSION['autenticat']  = true;
        header('Location: welcome.php');
    } else {
        header('Location: error.html');
    }

} else {
    header('Location: error.html');
}
exit;
?>
