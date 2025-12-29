# Configuración de Deploy Automático con Azure DevOps

## Descripción
Este pipeline se ejecuta automáticamente cada vez que haces push a la rama `main` y despliega los archivos por FTP al servidor de producción.

## Pasos para Configurar

### 1. Subir el archivo azure-pipelines.yml

```bash
git add azure-pipelines.yml
git commit -m "Agregar pipeline de Azure DevOps para deploy automático"
git push origin dev_marco
```

Luego hacer merge a main:
```bash
git checkout main
git merge dev_marco
git push origin main
```

### 2. Configurar Variables en Azure DevOps

1. Ve a tu proyecto en Azure DevOps
2. Navega a **Pipelines** → **Library** → **+ Variable group**
3. Crea un nuevo grupo de variables llamado "FTP_Deploy_Variables" con:

   - **FTP_HOST**: `ftp.tuservidor.com` (o la dirección que uses)
   - **FTP_USERNAME**: `tu_usuario_ftp`
   - **FTP_PASSWORD**: `tu_contraseña_ftp` ⚠️ Marca esta como **secreta** (🔒)
   - **FTP_REMOTE_PATH**: `/public_html` o `/httpdocs` (ruta donde están los archivos en el servidor)

4. Guarda el grupo de variables

### 3. Crear el Pipeline

1. En Azure DevOps, ve a **Pipelines** → **New Pipeline**
2. Selecciona **Azure Repos Git**
3. Selecciona tu repositorio
4. Selecciona **Existing Azure Pipelines YAML file**
5. Selecciona la rama `main` y el archivo `/azure-pipelines.yml`
6. Click en **Continue** y luego **Run**

### 4. Configurar el Trigger

El pipeline ya está configurado para ejecutarse automáticamente cuando:
- Haces push a la rama `main`
- Haces merge de `dev_marco` a `main` y luego push

No necesitas hacer nada manualmente después del primer setup.

## Flujo de Trabajo

```
1. Trabajas en la rama dev_marco
   │
   ├─ Haces commits y push a dev_marco
   │
2. Cuando estés listo para producción:
   │
   ├─ git checkout main
   ├─ git merge dev_marco
   ├─ git push origin main
   │
3. Azure DevOps detecta el push a main
   │
   ├─ Se ejecuta automáticamente el pipeline
   ├─ Sube todos los archivos por FTP
   │
4. ✅ Deploy completado
```

## Archivos Excluidos del Deploy

El pipeline NO sube estos archivos (por seguridad y limpieza):
- `.git/` - Archivos de Git
- `.github/` - Configuraciones de GitHub
- `.vscode/` - Configuraciones de VSCode
- `node_modules/` - Dependencias de Node
- `.env` - Variables de entorno (⚠️ IMPORTANTE)
- `.gitignore` - Archivo de Git
- `azure-pipelines.yml` - Este archivo de configuración
- `README.md` y otros `.md` - Documentación

## Verificar que el Deploy Funciona

1. Después de configurar, haz un pequeño cambio en algún archivo
2. Commit y push a dev_marco
3. Merge a main y push
4. Ve a Azure DevOps → Pipelines
5. Deberías ver el pipeline ejecutándose
6. Cuando termine, verifica que los cambios están en el servidor FTP

## Alternativa: Deploy Manual con Script

Si prefieres tener un script manual como backup, puedes usar este script de PowerShell:

**deploy.ps1:**
```powershell
# Configuración FTP
$ftpHost = "ftp://ftp.tuservidor.com"
$ftpUser = "tu_usuario"
$ftpPass = "tu_contraseña"
$ftpPath = "/public_html"

# Crear cliente FTP
$webclient = New-Object System.Net.WebClient
$webclient.Credentials = New-Object System.Net.NetworkCredential($ftpUser, $ftpPass)

# Subir archivos
Write-Host "Iniciando deploy por FTP..." -ForegroundColor Green
Get-ChildItem -Recurse -File | Where-Object {
    $_.FullName -notmatch '\\.git' -and
    $_.FullName -notmatch 'node_modules' -and
    $_.Name -ne '.env'
} | ForEach-Object {
    $uri = "$ftpHost$ftpPath/$($_.FullName.Replace((Get-Location).Path, '').Replace('\', '/'))"
    Write-Host "Subiendo: $($_.Name)" -ForegroundColor Yellow
    $webclient.UploadFile($uri, $_.FullName)
}

Write-Host "✅ Deploy completado!" -ForegroundColor Green
```

Ejecutar con:
```powershell
.\deploy.ps1
```

## Solución de Problemas

### El pipeline falla con error de FTP
- Verifica que las credenciales FTP sean correctas
- Verifica que el servidor FTP permita conexiones desde Azure (IP whitelisting)
- Verifica que la ruta remota exista

### Los archivos no se actualizan
- Verifica que el pipeline se haya ejecutado completamente
- Revisa los logs del pipeline en Azure DevOps
- Verifica que el FTP_REMOTE_PATH sea correcto

### Error de permisos
- Verifica que el usuario FTP tenga permisos de escritura
- Algunos servidores requieren permisos específicos (chmod 755 o 644)

## Notas Importantes

⚠️ **NUNCA** subas el archivo `.env` al repositorio ni al servidor por FTP usando el pipeline
⚠️ Configura el archivo `.env` manualmente en el servidor si es necesario
⚠️ Las credenciales FTP deben estar marcadas como secretas en Azure DevOps
⚠️ Si cambias de servidor FTP, actualiza las variables en Azure DevOps

## Contacto

Si tienes problemas con la configuración, revisa la documentación oficial:
- [Azure Pipelines YAML](https://docs.microsoft.com/azure/devops/pipelines/yaml-schema)
- [FTP Upload Task](https://docs.microsoft.com/azure/devops/pipelines/tasks/utility/ftp-upload)
