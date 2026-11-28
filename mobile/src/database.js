import * as SQLite from 'expo-sqlite';

// Aqui eu abro (ou crio, se ainda nao existir) o banco SQLite dentro do celular
// o arquivo do banco se chama washtec.db
const db = SQLite.openDatabaseSync('washtec.db');

// Essa funcao cria as tabelas do banco local
// IF NOT EXISTS faz criar so na primeira vez que o app abre
export function criarTabelas() {
  db.execSync(`
    CREATE TABLE IF NOT EXISTS agendamentos (
      idagendamento INTEGER PRIMARY KEY AUTOINCREMENT,
      idusuarios INTEGER,
      tipo_agendamento TEXT,
      data_agendamento TEXT,
      hora_agendamento TEXT,
      status_agendamento TEXT DEFAULT 'Pendente',
      observacoes TEXT,
      pedidos_idpedidos TEXT,
      sincronizado INTEGER DEFAULT 0
    );
  `);
  // A tabela tem as mesmas colunas da tabela agendamentos do PostgreSQL
  // a diferenca e a coluna sincronizado:
  // 0 = o agendamento so esta no celular, ainda nao foi para o PostgreSQL
  // 1 = o agendamento ja foi enviado para o PostgreSQL

  console.log('>>> Tabelas do SQLite criadas');
}

export default db;
