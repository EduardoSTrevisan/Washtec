import React, { useState, useEffect } from 'react';
import { 
  View, Text, StyleSheet, FlatList, ActivityIndicator, 
   TouchableOpacity 
} from 'react-native';
import AsyncStorage from '@react-native-async-storage/async-storage';
import { Ionicons } from '@expo/vector-icons';
import { SafeAreaView } from 'react-native-safe-area-context';
// Endereco do servidor (o IP fica so no arquivo src/config.js)
import { API_URL } from '../src/config';


export default function MinhasRoupasTela({ navigation }) {
  const [loading, setLoading] = useState(true);
  const [pedidos, setPedidos] = useState([]);

  const etapasProcesso = ['Pendente', 'Lavando', 'Finalizado', 'Entregue'];

  useEffect(() => {
    carregarRoupas();
  }, []);

  const carregarRoupas = async () => {
    try {
      const usuarioString = await AsyncStorage.getItem('washtec_user');
      const usuario = JSON.parse(usuarioString);

      if (!usuario || !usuario.id) return;

      //
      const urlAPI = API_URL + 'api_minhas_roupas.php';

      const resposta = await fetch(urlAPI, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ idusuarios: usuario.id })
      });

      const dados = await resposta.json();

      if (dados.erro === false) {
        setPedidos(dados.pedidos);
      } else {
        alert(dados.mensagem);
      }
    } catch (error) {
      console.error(error);
      alert('Erro de conexão com o servidor.');
    } finally {
      setLoading(false);
    }
  };

  const renderTimeline = (statusAtual) => {
    let statusFormatado = statusAtual.toLowerCase();
    if (statusFormatado === 'em lavagem') {
      statusFormatado = 'lavando';
    }

    const statusIndex = etapasProcesso.findIndex(etapa => etapa.toLowerCase() === statusFormatado);

    let corProgresso = '#E0E0E0'; 
    if (statusFormatado === 'pendente') {
      corProgresso = '#FF9800'; 
    } else if (statusFormatado === 'lavando') {
      corProgresso = '#007bff'; 
    } else if (statusFormatado === 'finalizado' || statusFormatado === 'entregue') {
      corProgresso = '#28a745'; 
    }

    return (
      <View style={styles.timelineContainer}>
        {etapasProcesso.map((etapa, index) => {
          const isCompleted = index <= statusIndex; 
          const isLast = index === etapasProcesso.length - 1;

          return (
            <View key={index} style={styles.etapaContainer}>
              <View style={[
                styles.bolinha, 
                isCompleted ? { backgroundColor: corProgresso } : styles.bolinhaInativa
              ]}>
                {isCompleted ? <Ionicons name="checkmark" size={14} color="#FFF" /> : null}
              </View>
              
              <Text style={[
                styles.textoEtapa, 
                isCompleted ? { color: corProgresso, fontWeight: 'bold' } : styles.textoEtapaInativa
              ]}>
                {etapa}
              </Text>

              {!isLast && (
                <View style={[
                  styles.linhaConexao, 
                  isCompleted && index < statusIndex ? { backgroundColor: corProgresso } : styles.linhaInativa
                ]} />
              )}
            </View>
          );
        })}
      </View>
    );
  };

  const renderItem = ({ item }) => {
  
    const isFinalizado = item.status.toLowerCase() === 'finalizado';

    return (
      <View style={styles.card}>
        <View style={styles.cardHeader}>
          <Text style={styles.tituloPedido}>Pedido #{item.idpedidos}</Text>
          <Text style={styles.dataPedido}>{item.data_formatada}</Text>
        </View>
        
        <Text style={styles.descricao}>{item.descricao}</Text>
        
        {renderTimeline(item.status)}
        
        <View style={styles.cardFooter}>
          <Text style={styles.valor}>Status: {item.status}</Text>
          
          
          {isFinalizado && (
            <TouchableOpacity 
              style={styles.botaoAgendar} 
              onPress={() => navigation.navigate('Agendamentos')}
            >
              <Ionicons name="calendar-outline" size={20} color="#FFF" style={{ marginRight: 8 }} />
              <Text style={styles.textoBotaoAgendar}>Agendar Entrega</Text>
            </TouchableOpacity>
          )}
        </View>
      </View>
    );
  };
  
  return (
    <SafeAreaView style={styles.container}>
      <Text style={styles.tituloTela}>Minhas Roupas</Text>

      {loading ? (
        <ActivityIndicator size="large" color="#003366" style={{ flex: 1 }} />
      ) : pedidos.length === 0 ? (
        <View style={styles.emptyContainer}>
          <Ionicons name="shirt-outline" size={60} color="#ccc" />
          <Text style={styles.emptyText}>Você não tem roupas em processo.</Text>
          <TouchableOpacity style={styles.botaoAtualizar} onPress={carregarRoupas}>
            <Text style={styles.textoBotaoAtualizar}>Atualizar Página</Text>
          </TouchableOpacity>
        </View>
      ) : (
        <FlatList
          data={pedidos}
          keyExtractor={(item) => item.idpedidos.toString()}
          renderItem={renderItem}
          contentContainerStyle={styles.lista}
          showsVerticalScrollIndicator={false}
          onRefresh={carregarRoupas} 
          refreshing={loading}
        />
      )}
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: '#F5F7FA', paddingHorizontal: 20 },
  tituloTela: { fontSize: 24, fontWeight: 'bold', color: '#1A1A1A', marginTop: 20, marginBottom: 15 },
  lista: { paddingBottom: 30 },
  
  card: { backgroundColor: '#FFF', borderRadius: 12, padding: 16, marginBottom: 15, elevation: 3, shadowColor: '#000', shadowOffset: { width: 0, height: 2 }, shadowOpacity: 0.1, shadowRadius: 4 },
  cardHeader: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center', marginBottom: 10 },
  tituloPedido: { fontSize: 18, fontWeight: 'bold', color: '#003366' },
  dataPedido: { fontSize: 14, color: '#888' },
  descricao: { fontSize: 16, color: '#444', marginBottom: 20 },
  
  timelineContainer: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center', marginBottom: 20, paddingHorizontal: 10 },
  etapaContainer: { alignItems: 'center', position: 'relative', flex: 1 },
  bolinha: { width: 24, height: 24, borderRadius: 12, justifyContent: 'center', alignItems: 'center', zIndex: 2 },
  bolinhaInativa: { backgroundColor: '#E0E0E0' }, 
  textoEtapa: { fontSize: 11, marginTop: 6, textAlign: 'center' },
  textoEtapaInativa: { color: '#999' },
  linhaConexao: { position: 'absolute', height: 3, top: 10, left: '50%', width: '100%', zIndex: 1 },
  linhaInativa: { backgroundColor: '#E0E0E0' },

  
  cardFooter: { borderTopWidth: 1, borderTopColor: '#EEE', paddingTop: 12 },
  valor: { fontSize: 16, fontWeight: 'bold', color: '#333', textAlign: 'right' },
  
  
  botaoAgendar: { 
    backgroundColor: '#003366', 
    flexDirection: 'row', 
    alignItems: 'center', 
    justifyContent: 'center', 
    paddingVertical: 12, 
    borderRadius: 8, 
    marginTop: 15 
  },
  textoBotaoAgendar: { 
    color: '#FFF', 
    fontSize: 16, 
    fontWeight: 'bold' 
  },
  
  emptyContainer: { flex: 1, justifyContent: 'center', alignItems: 'center' },
  emptyText: { fontSize: 16, color: '#777', marginTop: 15, marginBottom: 20 },
  botaoAtualizar: { backgroundColor: '#003366', paddingVertical: 10, paddingHorizontal: 20, borderRadius: 8 },
  textoBotaoAtualizar: { color: '#FFF', fontWeight: 'bold' }
});