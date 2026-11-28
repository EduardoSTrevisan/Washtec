@echo off
REM Cria o banco washtec_v4 e carrega as tabelas e os dados do WashTEC.
REM Pode rodar de novo: se o banco ja existir, as tabelas sao recriadas com os dados deste arquivo.
title Instalar banco WashTEC
set PGBIN=C:\Program Files\PostgreSQL\18\bin
if not exist "%PGBIN%\psql.exe" (
  echo Nao achei o PostgreSQL 18 em "%PGBIN%".
  echo Abra este arquivo no Bloco de Notas e troque a linha "set PGBIN=" pela pasta bin do seu PostgreSQL.
  pause
  exit /b 1
)
echo.
echo === Instalando o banco washtec_v4 ===
echo Vai pedir a senha do usuario postgres (a mesma do pgAdmin). Ela pode ser pedida duas vezes.
echo.
"%PGBIN%\createdb.exe" -h localhost -U postgres washtec_v4 2>nul
"%PGBIN%\psql.exe" -h localhost -U postgres -d washtec_v4 -q -f "%~dp0washtec_schema.sql"
if errorlevel 1 (
  echo.
  echo Deu erro. Confira se o PostgreSQL esta ligado e se a senha esta certa.
) else (
  echo.
  echo Pronto! Banco washtec_v4 instalado.
)
pause
