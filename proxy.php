<?php
/**
 * =====================================================
 * AVISO: Este arquivo NÃO é mais necessário!
 * =====================================================
 * 
 * A IA agora se comunica diretamente com o servidor
 * principal através de proxy-signals.php
 * 
 * Você pode DELETAR este arquivo com segurança.
 * 
 * =====================================================
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

echo json_encode([
    'success' => true,
    'message' => 'Este proxy não é mais necessário. A IA funciona sem ele.'
]);
?>