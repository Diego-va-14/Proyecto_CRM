<?php
$auditModel = new AuditModel();
$logs = array_reverse($auditModel->getAll()); 

// Descomenta la siguiente línea si quieres ver qué nombres de columnas detecta PHP:
// print_r($logs[0]); die();

$total = count($logs);
$logins = 0; $registros = 0; $fallidos = 0; $ips = [];

foreach ($logs as $l) {
    $ev = strtoupper($l['evento'] ?? $l['event'] ?? '');
    if (in_array($ev, ['LOGIN', 'OTP_VERIFIED'])) $logins++;
    if ($ev === 'REGISTER') $registros++;
    if (in_array($ev, ['FAILED', 'ERROR'])) $fallidos++;
    $ips[] = $l['ip'] ?? $l['direccion_ip'] ?? '::1';
}
$ips_unicas = count(array_unique($ips));
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Auditoría - AuthSystem</title>
    <link rel="stylesheet" href="css/audit.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-logo"><i  style="color: #10b981;"></i> AuthSystem</div>
    <div class="nav-menu">
        <a href="index.php?action=dashboard" class="nav-link">Panel</a>
        <a href="index.php?action=audit" class="nav-link active">Auditoría</a>
        <a href="index.php?action=logout" class="nav-link logout">Cerrar Sesión</a>
    </div>
</nav>

<div class="audit-container">
    <h2 class="audit-title">Registro de Auditoría</h2>

    <div class="stats-grid">
        <div class="stat-card"><h3><?php echo $total; ?></h3><p>Total eventos</p></div>
        <div class="stat-card"><h3><?php echo $logins; ?></h3><p>Logins</p></div>
        <div class="stat-card"><h3><?php echo $registros; ?></h3><p>Registros</p></div>
        <div class="stat-card"><h3><?php echo $fallidos; ?></h3><p>Fallidos</p></div>
        <div class="stat-card"><h3><?php echo $ips_unicas; ?></h3><p>IPs únicas</p></div>
    </div>

    <div class="table-wrapper">
        <table class="audit-table">
            <thead>
                <tr>
                    <th>FECHA/HORA</th>
                    <th>EVENTO</th>
                    <th>EMAIL</th>
                    <th>DIRECCIÓN IP</th>
                    <th>DETALLES</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $log): 
                    // PRUEBA ESTAS 3 OPCIONES SI SIGUE SIN APARECER:
                    // Busca en todas estas opciones hasta encontrar una que no esté vacía
$fecha = $log['fecha'] ?? 
         $log['Fecha'] ?? 
         $log['date'] ?? 
         $log['created_at'] ?? 
         $log['timestamp'] ?? 
         $log['fecha_hora'] ?? 
         'N/A';
                    $evento = $log['evento'] ?? $log['event'] ?? $log['Evento'] ?? 'INFO';
                    $email = $log['email'] ?? $log['user_email'] ?? $log['Correo'] ?? 'Sistema';
                    $ip = $log['ip'] ?? $log['direccion_ip'] ?? '::1';
                    $detalles = $log['detalles'] ?? $log['details'] ?? '';

                    if (strpos($detalles, '{') === 0) {
                        $json = json_decode($detalles, true);
                        $detalles = $json['message'] ?? $detalles;
                    }
                ?>
                <tr>
                    <td class="timestamp"><?php echo $fecha; ?></td>
                    <td>
                        <span class="badge badge-<?php echo strtolower(str_replace(' ', '_', $evento)); ?>">
                            <?php echo strtoupper($evento); ?>
                        </span>
                    </td>
                    <td><?php echo $email; ?></td>
                    <td><span class="ip-box"><?php echo $ip; ?></span></td>
                    <td class="details-cell"><?php echo $detalles; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>