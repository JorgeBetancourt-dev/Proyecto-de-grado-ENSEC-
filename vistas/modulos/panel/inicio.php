<?php
date_default_timezone_set('America/La_Paz');

$esMedico = isset($_SESSION["nombre_rol"]) && strtolower($_SESSION["nombre_rol"]) === "medico";

$mensajesDashboard = [
    "cita_no_pagada" => ["warning", "Esta cita todavía no fue pagada. Debe registrarse el pago antes de atenderla."],
];

// Fecha en español: "Jueves, 3 de diciembre"
$diasSemana = ["domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado"];
$meses = ["enero", "febrero", "marzo", "abril", "mayo", "junio", "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"];
$fechaTexto = ucfirst($diasSemana[(int) date("w")]) . ", " . (int) date("j") . " de " . $meses[(int) date("n") - 1];

// Datos del dashboard del médico
$citasHoy = [];
$atendidasHoy = 0;
$siguiente = null;
if ($esMedico) {
    $idMedico = (int) $_SESSION["IdUsuario"];
    $citasHoy = ControladorCitas::ctrMostrarCitasPendientesHoy($idMedico);
    $atendidasHoy = (int) ControladorCitas::ctrContarAtendidasHoy($idMedico);
    $siguiente = $citasHoy[0] ?? null; // la lista ya viene ordenada por hora
}
$pendientes = count($citasHoy);

function dmUrlAtender($cita)
{
    return "index.php?ruta=inicio&irAConsulta=" . (int) $cita["id_cita"];
}
?>

<?php if (isset($_SESSION["dashboard_error"]) && isset($mensajesDashboard[$_SESSION["dashboard_error"]])):
    [$icon, $title] = $mensajesDashboard[$_SESSION["dashboard_error"]];
?>
<script>
document.addEventListener("DOMContentLoaded", function () {
    Swal.fire({
        icon: <?= json_encode($icon) ?>,
        title: <?= json_encode($title) ?>,
        confirmButtonText: "Cerrar"
    });
});
</script>
<?php endif; unset($_SESSION["dashboard_error"]); ?>

<?php if ($esMedico): ?>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap">
<style>
    .dm {
        --dm-primario: #00648f;
        --dm-primario-oscuro: #004d6e;
        --dm-fondo: #e4f0ff;
        --dm-tarjeta: #ffffff;
        --dm-texto: #141a21;
        --dm-suave: #4a5663;
        --dm-linea: #e6eaee;
        font-family: "Outfit", "Segoe UI", Roboto, Arial, sans-serif;
        color: var(--dm-texto);
        background: var(--dm-fondo);
        border-radius: 12px;
        overflow: hidden;
    }
    .dm-encabezado {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding: 24px 32px;
        background: #fff;
        border-bottom: 1px solid var(--dm-linea);
    }
    .dm-encabezado h1 { margin: 0; font-size: 1.75rem; font-weight: 600; line-height: 1.15; }
    .dm-encabezado p { margin: 4px 0 0; font-size: .9rem; color: var(--dm-suave); }
    .dm-cuerpo { padding: 28px 32px 40px; }

    .dm-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 8px;
        border: 1px solid var(--dm-primario);
        background: var(--dm-primario);
        color: #fff;
        font: inherit;
        font-size: .9rem;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }
    .dm-btn:hover { background: var(--dm-primario-oscuro); border-color: var(--dm-primario-oscuro); color: #fff; text-decoration: none; }
    .dm-btn:focus-visible { outline: 3px solid #7fc4e4; outline-offset: 2px; }
    .dm-btn-lg { padding: 12px 20px; }
    .dm-btn-linea { background: #fff; color: var(--dm-primario); }
    .dm-btn-linea:hover { background: #eaf5fb; color: var(--dm-primario-oscuro); }
    .dm-btn[aria-disabled="true"] { opacity: .45; pointer-events: none; }

    .dm-resumen {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 24px;
    }
    .dm-dato {
        background: var(--dm-tarjeta);
        border-radius: 14px;
        padding: 22px 24px;
        box-shadow: 0 1px 4px rgba(0, 60, 100, .08);
    }
    .dm-dato-etiqueta { margin: 0; font-size: .9rem; color: var(--dm-suave); }
    .dm-dato-valor { margin: 6px 0 0; font-size: 2rem; font-weight: 700; line-height: 1.2; }
    .dm-dato-valor.es-primario { color: var(--dm-primario); }
    .dm-dato-nota { margin: 4px 0 0; font-size: .8rem; color: var(--dm-suave); }
    .dm-dato.es-destacado { background: var(--dm-primario); color: #fff; }
    .dm-dato.es-destacado .dm-dato-etiqueta { color: #d3ecf8; }
    .dm-dato.es-destacado .dm-dato-valor { font-size: 1.5rem; }
    .dm-dato.es-destacado .dm-dato-nota { color: #fff; font-weight: 600; }

    .dm-cola {
        background: var(--dm-tarjeta);
        border-radius: 14px;
        padding: 26px 24px 12px;
        box-shadow: 0 1px 4px rgba(0, 60, 100, .08);
    }
    .dm-cola-cab {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 8px;
    }
    .dm-cola-cab h2 { margin: 0; font-size: 1.3rem; font-weight: 600; }
    .dm-cola-cab span { font-size: .8rem; color: var(--dm-suave); }
    .dm-lista { list-style: none; margin: 0; padding: 0; }
    .dm-fila {
        display: grid;
        grid-template-columns: 64px 1fr auto;
        align-items: center;
        gap: 16px;
        padding: 14px 0;
        border-bottom: 1px solid var(--dm-linea);
    }
    .dm-fila:last-child { border-bottom: 0; }
    .dm-hora { font-family: "Consolas", "Courier New", monospace; font-size: .85rem; color: var(--dm-primario); }
    .dm-paciente { font-weight: 600; }
    .dm-detalle { display: block; font-size: .78rem; font-weight: 400; color: var(--dm-suave); }
    .dm-vacio { padding: 28px 0 24px; color: var(--dm-suave); }

    @media (max-width: 768px) {
        .dm-encabezado, .dm-cuerpo { padding-left: 16px; padding-right: 16px; }
        .dm-resumen { grid-template-columns: 1fr; }
        .dm-fila { grid-template-columns: 52px 1fr; }
        .dm-fila .dm-btn { grid-column: 1 / -1; justify-content: center; }
    }
</style>

<div class="dm">
    <div class="dm-encabezado">
        <div>
            <h1>Agenda y Citas Pendientes</h1>
            <p><?= htmlspecialchars($fechaTexto) ?></p>
        </div>
        <?php if ($siguiente): ?>
            <a class="dm-btn dm-btn-lg" href="<?= dmUrlAtender($siguiente) ?>">
                <i class="fa fa-play" aria-hidden="true"></i> Llamar siguiente paciente
            </a>
        <?php else: ?>
            <span class="dm-btn dm-btn-lg" aria-disabled="true">
                <i class="fa fa-play" aria-hidden="true"></i> Llamar siguiente paciente
            </span>
        <?php endif; ?>
    </div>

    <div class="dm-cuerpo">
        <div class="dm-resumen">
            <div class="dm-dato">
                <p class="dm-dato-etiqueta">Pendientes de atención</p>
                <p class="dm-dato-valor es-primario"><?= $pendientes ?></p>
            </div>
            <div class="dm-dato">
                <p class="dm-dato-etiqueta">Consultas atendidas hoy</p>
                <p class="dm-dato-valor"><?= $atendidasHoy ?></p>
            </div>
            <div class="dm-dato es-destacado">
                <p class="dm-dato-etiqueta">Siguiente paciente</p>
                <?php if ($siguiente): ?>
                    <p class="dm-dato-valor"><?= htmlspecialchars($siguiente["nombre"] . " " . $siguiente["apellidos"]) ?></p>
                    <p class="dm-dato-nota"><?= date("H:i", strtotime($siguiente["fecha_hora"])) ?></p>
                <?php else: ?>
                    <p class="dm-dato-valor">Sin pacientes</p>
                    <p class="dm-dato-nota">No quedan citas por atender hoy</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="dm-cola">
            <div class="dm-cola-cab">
                <h2>Cola de atención de hoy</h2>
                <span>Ordenado por hora de cita</span>
            </div>

            <?php if (empty($citasHoy)): ?>
                <p class="dm-vacio">No tienes citas pendientes para hoy.</p>
            <?php else: ?>
                <ul class="dm-lista">
                    <?php foreach ($citasHoy as $i => $c): ?>
                    <li class="dm-fila">
                        <span class="dm-hora"><?= date("H:i", strtotime($c["fecha_hora"])) ?></span>
                        <span class="dm-paciente">
                            <?= htmlspecialchars($c["nombre"] . " " . $c["apellidos"]) ?>
                            <span class="dm-detalle">
                                CI <?= htmlspecialchars($c["ci"]) ?> · <?= htmlspecialchars($c["tipo_cita"] ?? "Sin especificar") ?>
                            </span>
                        </span>
                        <a class="dm-btn <?= $i === 0 ? "" : "dm-btn-linea" ?>" href="<?= dmUrlAtender($c) ?>">
                            Atender
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php else: ?>
<!-- Dashboard de los demás roles (pendiente de rediseñar) -->
<div class="row">
    <div class="col-12">
        <div class="card mb-3">
            <div class="row p-3">
                <div class="col-md-8">
                    <div class="card-body">
                        <h3>Bienvenido <?= htmlspecialchars($_SESSION["nombre"] . " " . $_SESSION["apellido"]) ?></h3>
                        <p class="card-text pt-2">Que vamos a realizar hoy</p>
                    </div>
                </div>
                <div class="col-md-4 p-1">
                    <img src="vistas/assets/img/img_dashboard1.png" class="img-fluid rounded-start" alt="">
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>