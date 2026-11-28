import db from './database';
// Endereco do servidor (o IP fica so no arquivo config.js)
import { API_URL } from './config';

// Endereco da API que grava o agendamento no PostgreSQL (a mesma que o app ja usava)
const urlAPI = API_URL + 'api_criar_agendamento.php';

// Essa funcao pega os agendamentos que estao so no celular (sincronizado = 0)
// e manda um por um para o PostgreSQL usando a API em JSON
// ela devolve quantos agendamentos conseguiu enviar
export async function sincronizarAgendamentos() {
  let enviados = 0;

  try {
    // getAllSync faz o SELECT e devolve uma lista com todas as linhas
    const pendentes = db.getAllSync('SELECT * FROM agendamentos WHERE sincronizado = 0');

    console.log('>>> Agendamentos para sincronizar: ' + pendentes.length);

    for (let i = 0; i < pendentes.length; i++) {
      const agendamento = pendentes[i];

      // Manda o agendamento em JSON para a API, igual o app ja fazia
      const resposta = await fetch(urlAPI, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          idusuarios: agendamento.idusuarios,
          tipo_agendamento: agendamento.tipo_agendamento,
          data_agendamento: agendamento.data_agendamento,
          hora_agendamento: agendamento.hora_agendamento,
          observacoes: agendamento.observacoes,
          idpedido: agendamento.pedidos_idpedidos
        })
      });

      const dados = await resposta.json();

      // Se a API gravou no PostgreSQL, eu marco no SQLite que ja foi sincronizado
      if (dados.erro === false) {
        db.runSync('UPDATE agendamentos SET sincronizado = 1 WHERE idagendamento = ?', [agendamento.idagendamento]);
        enviados = enviados + 1;
      } else {
        console.log('API recusou o agendamento ' + agendamento.idagendamento + ': ' + dados.mensagem);
      }
    }
  } catch (erro) {
    // Cai aqui se estiver sem internet ou o servidor estiver desligado
    // os agendamentos continuam com sincronizado = 0 e vao na proxima vez
    console.log('Erro ao sincronizar:', erro);
  }

  console.log('>>> Agendamentos sincronizados: ' + enviados);
  return enviados;
}
