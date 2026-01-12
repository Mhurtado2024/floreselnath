<?php
/**
 * Script para verificar información del servidor y soporte para tecnologías
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Información del Servidor</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .seccion {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 3px solid #007bff;
            padding-bottom: 10px;
        }
        h2 {
            color: #007bff;
            margin-top: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #f8f9fa;
            font-weight: bold;
        }
        .yes {
            color: #28a745;
            font-weight: bold;
        }
        .no {
            color: #dc3545;
            font-weight: bold;
        }
        .info {
            background: #e7f3ff;
            border-left: 4px solid #007bff;
            padding: 15px;
            margin: 20px 0;
        }
        code {
            background: #f4f4f4;
            padding: 2px 6px;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <h1>🖥️ Información del Servidor y Soporte de Tecnologías</h1>

    <!-- INFORMACIÓN BÁSICA DEL SERVIDOR -->
    <div class="seccion">
        <h2>📋 Información Básica</h2>
        <table>
            <tr>
                <th>Propiedad</th>
                <th>Valor</th>
            </tr>
            <tr>
                <td>Sistema Operativo</td>
                <td><strong><?php echo PHP_OS; ?></strong></td>
            </tr>
            <tr>
                <td>Arquitectura</td>
                <td><?php echo php_uname('m'); ?></td>
            </tr>
            <tr>
                <td>Versión del Kernel</td>
                <td><?php echo php_uname('r'); ?></td>
            </tr>
            <tr>
                <td>Servidor Web</td>
                <td><strong><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'No disponible'; ?></strong></td>
            </tr>
            <tr>
                <td>Versión de PHP</td>
                <td><strong><?php echo phpversion(); ?></strong></td>
            </tr>
            <tr>
                <td>PHP SAPI</td>
                <td><?php echo php_sapi_name(); ?></td>
            </tr>
            <tr>
                <td>Document Root</td>
                <td><code><?php echo $_SERVER['DOCUMENT_ROOT'] ?? 'No disponible'; ?></code></td>
            </tr>
            <tr>
                <td>Cuenta de Usuario</td>
                <td><?php echo get_current_user(); ?></td>
            </tr>
        </table>
    </div>

    <!-- DETECCIÓN DE .NET -->
    <div class="seccion">
        <h2>🔷 Soporte de .NET</h2>

        <?php
        $dotnetInstalled = false;
        $dotnetVersion = 'No detectado';

        // Verificar si existe el comando dotnet
        $output = [];
        $returnVar = 0;
        @exec('dotnet --version 2>&1', $output, $returnVar);

        if ($returnVar === 0 && !empty($output)) {
            $dotnetInstalled = true;
            $dotnetVersion = implode("\n", $output);
        }

        // Verificar si existe Mono (alternativa open-source de .NET)
        $monoInstalled = false;
        $monoVersion = 'No detectado';
        $outputMono = [];
        $returnVarMono = 0;
        @exec('mono --version 2>&1', $outputMono, $returnVarMono);

        if ($returnVarMono === 0 && !empty($outputMono)) {
            $monoInstalled = true;
            $monoVersion = implode("\n", $outputMono);
        }
        ?>

        <table>
            <tr>
                <th>Tecnología</th>
                <th>Estado</th>
                <th>Versión</th>
            </tr>
            <tr>
                <td>.NET Core / .NET</td>
                <td class="<?php echo $dotnetInstalled ? 'yes' : 'no'; ?>">
                    <?php echo $dotnetInstalled ? '✓ INSTALADO' : '✗ NO INSTALADO'; ?>
                </td>
                <td><code><?php echo htmlspecialchars($dotnetVersion); ?></code></td>
            </tr>
            <tr>
                <td>Mono (.NET alternativo)</td>
                <td class="<?php echo $monoInstalled ? 'yes' : 'no'; ?>">
                    <?php echo $monoInstalled ? '✓ INSTALADO' : '✗ NO INSTALADO'; ?>
                </td>
                <td><code><?php echo htmlspecialchars($monoVersion); ?></code></td>
            </tr>
        </table>

        <?php if (!$dotnetInstalled && !$monoInstalled): ?>
        <div class="info">
            <strong>⚠️ .NET NO está disponible en este servidor</strong>
            <p>Este hosting solo soporta aplicaciones PHP. Para usar .NET necesitarías:</p>
            <ul>
                <li>Migrar a un hosting con soporte .NET (Windows hosting o Linux con .NET Core)</li>
                <li>Usar servicios cloud como Azure App Service, AWS, o DigitalOcean</li>
                <li>Contratar un VPS y configurar .NET manualmente</li>
            </ul>
        </div>
        <?php else: ?>
        <div class="info" style="background: #d4edda; border-left-color: #28a745;">
            <strong>✓ .NET está disponible en este servidor</strong>
            <p>Puedes desarrollar aplicaciones ASP.NET Core en este hosting.</p>
        </div>
        <?php endif; ?>
    </div>

    <!-- OTRAS TECNOLOGÍAS -->
    <div class="seccion">
        <h2>🛠️ Otras Tecnologías Disponibles</h2>

        <?php
        function checkCommand($command, $name) {
            $output = [];
            $returnVar = 0;
            @exec("$command 2>&1", $output, $returnVar);
            $installed = ($returnVar === 0 || ($returnVar === 1 && !empty($output)));
            $version = $installed ? implode(" ", array_slice($output, 0, 1)) : 'No instalado';
            return [
                'name' => $name,
                'installed' => $installed,
                'version' => $version
            ];
        }

        $technologies = [
            checkCommand('node --version', 'Node.js'),
            checkCommand('npm --version', 'NPM'),
            checkCommand('python --version', 'Python'),
            checkCommand('python3 --version', 'Python 3'),
            checkCommand('ruby --version', 'Ruby'),
            checkCommand('java -version', 'Java'),
            checkCommand('go version', 'Go'),
            checkCommand('composer --version', 'Composer (PHP)'),
            checkCommand('git --version', 'Git'),
        ];
        ?>

        <table>
            <tr>
                <th>Tecnología</th>
                <th>Estado</th>
                <th>Versión</th>
            </tr>
            <?php foreach ($technologies as $tech): ?>
            <tr>
                <td><?php echo $tech['name']; ?></td>
                <td class="<?php echo $tech['installed'] ? 'yes' : 'no'; ?>">
                    <?php echo $tech['installed'] ? '✓ INSTALADO' : '✗ NO INSTALADO'; ?>
                </td>
                <td><code><?php echo htmlspecialchars($tech['version']); ?></code></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <!-- EXTENSIONES PHP -->
    <div class="seccion">
        <h2>📦 Extensiones PHP Cargadas</h2>
        <p>Total de extensiones: <strong><?php echo count(get_loaded_extensions()); ?></strong></p>
        <div style="column-count: 3; column-gap: 20px;">
            <?php
            $extensions = get_loaded_extensions();
            sort($extensions);
            foreach ($extensions as $ext) {
                echo "<div style='break-inside: avoid;'>• " . htmlspecialchars($ext) . "</div>";
            }
            ?>
        </div>
    </div>

    <!-- RECOMENDACIONES -->
    <div class="seccion">
        <h2>💡 Recomendaciones</h2>

        <?php if (!$dotnetInstalled && !$monoInstalled): ?>
        <div class="info">
            <h3>Para usar .NET, considera estas opciones:</h3>
            <ol>
                <li><strong>Azure App Service</strong> - Hosting de Microsoft optimizado para .NET
                    <br>Precio: ~$13/mes
                    <br>URL: <a href="https://azure.microsoft.com/services/app-service/" target="_blank">azure.microsoft.com/app-service</a>
                </li>

                <li><strong>DigitalOcean App Platform</strong> - Soporte .NET en Linux
                    <br>Precio: ~$5/mes
                    <br>URL: <a href="https://www.digitalocean.com/products/app-platform" target="_blank">digitalocean.com/app-platform</a>
                </li>

                <li><strong>AWS Elastic Beanstalk</strong> - Servicio de AWS para .NET
                    <br>Precio: Variable según uso
                    <br>URL: <a href="https://aws.amazon.com/elasticbeanstalk/" target="_blank">aws.amazon.com/elasticbeanstalk</a>
                </li>

                <li><strong>Hosting Windows compartido</strong> - Proveedores con soporte .NET
                    <br>Ejemplos: SmarterASP.NET, WinHost, DiscountASP.NET
                    <br>Precio: ~$10-20/mes
                </li>
            </ol>
        </div>
        <?php endif; ?>

        <div class="info" style="background: #fff3cd; border-left-color: #ffc107;">
            <h3>Tecnologías disponibles en tu hosting actual:</h3>
            <ul>
                <li><strong>PHP <?php echo phpversion(); ?></strong> - Ya lo estás usando ✓</li>
                <?php if (checkCommand('node --version', 'Node.js')['installed']): ?>
                <li><strong>Node.js</strong> - Puedes crear aplicaciones JavaScript en servidor ✓</li>
                <?php endif; ?>
                <?php if (checkCommand('python3 --version', 'Python')['installed']): ?>
                <li><strong>Python</strong> - Puedes usar Django o FastAPI ✓</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <p style="text-align: center; color: #6c757d; margin-top: 30px;">
        Generado: <?php echo date('Y-m-d H:i:s'); ?>
    </p>
</body>
</html>
