import db from './database';

// Essa funcao grava o agendamento PRIMEIRO no SQLite do celular
// ele entra com sincronizado = 0, porque ainda nao foi para o PostgreSQL
export function inserirAgendamento(idusuarios, tipo, data, hora, observacoes, pedidos) {
  try {
    let SQL = `INSERT INTO agendamentos
      (idusuarios, tipo_agendamento, data_agendamento, hora_agendamento, observacoes, pedidos_idpedidos, sincronizado)
      VALUES (?, ?, ?, ?, ?, ?, 0)`;

    // runSync roda o INSERT colocando os valores no lugar de cada ?
    db.runSync(SQL, [idusuarios, tipo, data, hora, observacoes, pedidos]);

    console.log('>>> Agendamento salvo no SQLite!');
    return true;
  } catch (erro) {
    console.log('Erro ao salvar agendamento no SQLite:', erro);
    return false;
  }
}
