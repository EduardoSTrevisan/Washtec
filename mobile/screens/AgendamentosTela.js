import React, { useState, useEffect } from 'react';
import { 
  View, Text, StyleSheet, TextInput, TouchableOpacity, 
  KeyboardAvoidingView, Platform, ScrollView, ActivityIndicator
} from 'react-native';
import AsyncStorage from '@react-native-async-storage/async-storage';
import { Ionicons } from '@expo/vector-icons';
import DateTimePicker from '@react-native-community/datetimepicker';
import { SafeAreaView } from 'react-native-safe-area-context';
// Endereco do servidor (o IP fica so no arquivo src/config.js)
import { API_URL } from '../src/config';
// Funcoes do SQLite: gravar no celular e depois mandar para o PostgreSQL
import { inserirAgendamento } from '../src/inserirAgendamento';
import { sincronizarAgendamentos } from '../src/sincronizarAgendamentos';

export default function AgendamentoTela({ navigation }) {
  const [cep, setCep] = useState('');
  const [rua, setRua] = useState('');
  const [numero, setNumero] = useState('');
  const [bairro, setBairro] = useState('');
  const [cidade, setCidade] = useState('');
  const [estado, setEstado] = useState('');
  const [observacoes, setObservacoes] = useState('');
  
  const [tipo, setTipo] = useState('Entrega');
  const [data, setData] = useState(new Date());
  const [hora, setHora] = useState(new Date());
  
  const [showDatePicker, setShowDatePicker] = useState(false);
  const [showTimePicker, setShowTimePicker] = useState(false);
  const [buscandoCep, setBuscandoCep] = useState(false);
  const [enviando, setEnviando] = useState(false);

  
  const [pedidosProntos, setPedidosProntos] = useState([]);
  const [pedidosSelecionados, setPedidosSelecionados] = useState([]);

  useEffect(() => {
    const obterPedidosProntos = async () => {
      try {
        const usuarioString = await AsyncStorage.getItem('washtec_user');
        const usuario = JSON.parse(usuarioString);
        
        //
        const urlAPI = API_URL + 'api_pedidos_finalizados.php';
        const resposta = await fetch(urlAPI, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ idusuarios: usuario.id })
        });
        const dados = await resposta.json();
        if (!dados.erro) {
          setPedidosProntos(dados.pedidos);
        }
      } catch (error) {
        console.error(error);
      }
    };
    obterPedidosProntos();
  }, []);

  const buscarCep = async () => {
    if (cep.length !== 8) {
      alert('Digite o CEP apenas com 8 números.');
      return;
    }
    setBuscandoCep(true);
    try {
      const resposta = await fetch(`https://viacep.com.br/ws/${cep}/json/`);
      const dados = await resposta.json();
      if (dados.erro) {
        alert('CEP não encontrado.');
      } else {
        setRua(dados.logradouro);
        setBairro(dados.bairro);
        setCidade(dados.localidade);
        setEstado(dados.uf);
      }
    } catch (error) {
      alert('Erro ao buscar o CEP.');
    } finally {
      setBuscandoCep(false);
    }
  };

  const onChangeData = (event, selectedDate) => {
    setShowDatePicker(false);
    if (selectedDate) setData(selectedDate);
  };

  const onChangeHora = (event, selectedTime) => {
    setShowTimePicker(false);
    if (selectedTime) setHora(selectedTime);
  };

  
  const togglePedido = (idPedido) => {
    if (pedidosSelecionados.includes(idPedido)) {
      
      setPedidosSelecionados(pedidosSelecionados.filter(id => id !== idPedido));
    } else {
      
      setPedidosSelecionados([...pedidosSelecionados, idPedido]);
    }
  };

  const handleAgendar = async () => {
    if (!rua || !numero || !bairro) {
      alert('Por favor, preencha o endereço completo e o número.');
      return;
    }

    
    if (tipo === 'Entrega' && pedidosProntos.length > 0 && pedidosSelecionados.length === 0) {
      alert('Por favor, selecione pelo menos um pedido pronto para entrega.');
      return;
    }

    setEnviando(true);
    try {
      const usuarioString = await AsyncStorage.getItem('washtec_user');
      const usuario = JSON.parse(usuarioString);

      if (!usuario || !usuario.id) {
        alert('Erro de sessão. Faça o login novamente.');
        setEnviando(false);
        return;
      }

      const ano = data.getFullYear();
      const mes = String(data.getMonth() + 1).padStart(2, '0');
      const dia = String(data.getDate()).padStart(2, '0');
      const dataFormatada = `${ano}-${mes}-${dia}`;

      const horas = String(hora.getHours()).padStart(2, '0');
      const minutos = String(hora.getMinutes()).padStart(2, '0');
      const horaFormatada = `${horas}:${minutos}`;

      const enderecoCompleto = `${rua}, Nº ${numero}, ${bairro}. ${cidade}-${estado}.`;
      const obsFinal = `Endereço: ${enderecoCompleto} | Obs: ${observacoes}`;

      // 1. PRIMEIRO eu salvo o agendamento no SQLite do celular
      const pedidos = pedidosSelecionados.length > 0 ? pedidosSelecionados.join(', ') : null;
      const salvou = inserirAgendamento(usuario.id, tipo, dataFormatada, horaFormatada, obsFinal, pedidos);

      if (!salvou) {
        alert('Erro ao salvar o agendamento no celular.');
        return;
      }

      // 2. DEPOIS eu tento mandar para o PostgreSQL (sincronizar)
      const enviados = await sincronizarAgendamentos();

      if (enviados > 0) {
        alert('Agendamento confirmado com sucesso!');
      } else {
        // Se nao conseguiu enviar, o agendamento fica guardado no celular
        // e vai ser enviado na proxima vez que o app sincronizar
        alert('Agendamento salvo no celular! Ele sera enviado quando o servidor estiver disponivel.');
      }
      navigation.goBack();

    } catch (error) {
      alert('Erro ao salvar o agendamento.');
    } finally {
      setEnviando(false);
    }
  };

  return (
    <SafeAreaView style={styles.container}>
      <KeyboardAvoidingView behavior={Platform.OS === 'ios' ? 'padding' : undefined} style={{ flex: 1 }}>
        <ScrollView contentContainerStyle={styles.scroll}>
          
          <View style={styles.tipoContainer}>
            <TouchableOpacity style={[styles.tipoBotao, tipo === 'Entrega' && styles.tipoAtivo]} onPress={() => setTipo('Entrega')}>
              <Text style={[styles.tipoTexto, tipo === 'Entrega' && styles.textoAtivo]}>Entrega</Text>
            </TouchableOpacity>
            <TouchableOpacity style={[styles.tipoBotao, tipo === 'Coleta' && styles.tipoAtivo]} onPress={() => setTipo('Coleta')}>
              <Text style={[styles.tipoTexto, tipo === 'Coleta' && styles.textoAtivo]}>Coleta</Text>
            </TouchableOpacity>
          </View>

          
          {tipo === 'Entrega' && pedidosProntos.length > 0 && (
             <View style={styles.pedidosContainer}>
               <Text style={styles.sectionTitle}>Selecione os Pedidos Prontos</Text>
               {pedidosProntos.map((item) => {
                 const isSelecionado = pedidosSelecionados.includes(item.idpedidos);

                 return (
                   <TouchableOpacity 
                     key={item.idpedidos} 
                     style={[styles.pedidoCard, isSelecionado && styles.pedidoAtivo]}
                     onPress={() => togglePedido(item.idpedidos)}
                   >
                     <View style={styles.pedidoRow}>
                       <Ionicons 
                         name={isSelecionado ? "checkmark-circle" : "ellipse-outline"} 
                         size={24} 
                         color={isSelecionado ? "#FFF" : "#CCC"} 
                       />
                       <Text style={[styles.pedidoTexto, isSelecionado && styles.pedidoTextoAtivo]}>
                         Pedido #{item.idpedidos} - {item.pecas}
                       </Text>
                     </View>
                   </TouchableOpacity>
                 );
               })}
             </View>
          )}

          <Text style={styles.sectionTitle}>Endereço</Text>
          
          <View style={styles.cepContainer}>
            <TextInput style={styles.inputCep} placeholder="CEP (só números)" keyboardType="numeric" maxLength={8} value={cep} onChangeText={setCep} />
            <TouchableOpacity style={styles.botaoCep} onPress={buscarCep}>
              {buscandoCep ? <ActivityIndicator color="#FFF" /> : <Ionicons name="search" size={20} color="#FFF" />}
            </TouchableOpacity>
          </View>

          <View style={styles.row}>
            <TextInput style={[styles.input, { flex: 3, marginRight: 10 }]} placeholder="Rua" value={rua} onChangeText={setRua} />
            <TextInput style={[styles.input, { flex: 1 }]} placeholder="Nº" keyboardType="numeric" value={numero} onChangeText={setNumero} />
          </View>

          <TextInput style={styles.input} placeholder="Bairro" value={bairro} onChangeText={setBairro} />
          
          <View style={styles.row}>
            <TextInput style={[styles.input, { flex: 2, marginRight: 10 }]} placeholder="Cidade" value={cidade} onChangeText={setCidade} />
            <TextInput style={[styles.input, { flex: 1 }]} placeholder="UF (Ex: SP)" maxLength={2} value={estado} onChangeText={setEstado} />
          </View>

          <Text style={styles.sectionTitle}>Data e Hora</Text>

          <View style={styles.row}>
            <TouchableOpacity style={styles.botaoDataHora} onPress={() => setShowDatePicker(true)}>
              <Ionicons name="calendar-outline" size={20} color="#007bff" style={{ marginRight: 8 }} />
              <Text style={styles.textoDataHora}>{data.toLocaleDateString('pt-BR')}</Text>
            </TouchableOpacity>

            <TouchableOpacity style={styles.botaoDataHora} onPress={() => setShowTimePicker(true)}>
              <Ionicons name="time-outline" size={20} color="#007bff" style={{ marginRight: 8 }} />
              <Text style={styles.textoDataHora}>
                {String(hora.getHours()).padStart(2, '0')}:{String(hora.getMinutes()).padStart(2, '0')}
              </Text>
            </TouchableOpacity>
          </View>

          {showDatePicker && (
            <DateTimePicker value={data} mode="date" display="default" onValueChange={onChangeData} onDismiss={() => setShowDatePicker(false)} />
          )}
          {showTimePicker && (
            <DateTimePicker value={hora} mode="time" is24Hour={true} display="default" onValueChange={onChangeHora} onDismiss={() => setShowTimePicker(false)} />
          )}

          <Text style={styles.sectionTitle}>Detalhes</Text>
          <TextInput style={[styles.input, styles.textArea]} placeholder="Complemento, cor da casa, interfone..." multiline numberOfLines={3} value={observacoes} onChangeText={setObservacoes} />

          <TouchableOpacity style={styles.botaoAgendar} onPress={handleAgendar} disabled={enviando}>
            {enviando ? <ActivityIndicator color="#FFF" /> : <Text style={styles.textoBotaoAgendar}>Confirmar Agendamento</Text>}
          </TouchableOpacity>
          
        </ScrollView>
      </KeyboardAvoidingView>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: '#F5F7FA' },
  scroll: { padding: 20, paddingBottom: 40 },
  sectionTitle: { fontSize: 16, fontWeight: 'bold', color: '#333', marginTop: 15, marginBottom: 10 },
  tipoContainer: { flexDirection: 'row', backgroundColor: '#E0E5EC', borderRadius: 10, padding: 4, marginTop: 10 },
  tipoBotao: { flex: 1, paddingVertical: 12, alignItems: 'center', borderRadius: 8 },
  tipoAtivo: { backgroundColor: '#003366', elevation: 2 },
  tipoTexto: { fontSize: 16, color: '#666', fontWeight: 'bold' },
  textoAtivo: { color: '#FFF' },
  
  pedidosContainer: { marginTop: 10 },
  pedidoCard: { backgroundColor: '#FFF', padding: 15, borderRadius: 8, marginBottom: 8, borderWidth: 1, borderColor: '#DDD' },
  pedidoAtivo: { backgroundColor: '#003366', borderColor: '#003366' },
  pedidoRow: { flexDirection: 'row', alignItems: 'center' },
  pedidoTexto: { fontSize: 15, color: '#333', marginLeft: 10, flex: 1 },
  pedidoTextoAtivo: { color: '#FFF', fontWeight: 'bold' },

  row: { flexDirection: 'row', justifyContent: 'space-between' },
  input: { backgroundColor: '#FFF', borderWidth: 1, borderColor: '#DDD', borderRadius: 8, paddingHorizontal: 15, height: 50, marginBottom: 15, fontSize: 16 },
  textArea: { height: 80, textAlignVertical: 'top', paddingTop: 12 },
  cepContainer: { flexDirection: 'row', marginBottom: 15 },
  inputCep: { flex: 1, backgroundColor: '#FFF', borderWidth: 1, borderColor: '#DDD', borderRadius: 8, paddingHorizontal: 15, height: 50, fontSize: 16, borderTopRightRadius: 0, borderBottomRightRadius: 0 },
  botaoCep: { backgroundColor: '#003366', width: 60, justifyContent: 'center', alignItems: 'center', borderTopRightRadius: 8, borderBottomRightRadius: 8 },
  botaoDataHora: { flex: 1, flexDirection: 'row', backgroundColor: '#FFF', borderWidth: 1, borderColor: '#007bff', borderRadius: 8, height: 50, justifyContent: 'center', alignItems: 'center', marginHorizontal: 5 },
  textoDataHora: { fontSize: 16, color: '#007bff', fontWeight: 'bold' },
  botaoAgendar: { backgroundColor: '#28a745', height: 55, borderRadius: 12, justifyContent: 'center', alignItems: 'center', marginTop: 20 },
  textoBotaoAgendar: { color: '#FFF', fontSize: 18, fontWeight: 'bold' }
});