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

export default function HistoricoTela() {
  const [loading, setLoading] = useState(true);
  const [historico, setHistorico] = useState([]);

  useEffect(() => {
    carregarHistorico();
  }, []);

  const carregarHistorico = async () => {
    try {
      const usuarioString = await AsyncStorage.getItem('washtec_user');
      const usuario = JSON.parse(usuarioString);

      if (!usuario || !usuario.id) return;

      //
      const urlAPI = API_URL + 'api_historico.php';

      const resposta = await fetch(urlAPI, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ idusuarios: usuario.id })
      });

      const dados = await resposta.json();

      if (dados.erro === false) {
        setHistorico(dados.pedidos);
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

  const renderItem = ({ item }) => (
    <View style={styles.card}>
      <View style={styles.cardHeader}>
        <Text style={styles.tituloPedido}>Pedido #{item.idpedidos}</Text>
        <View style={styles.badgeEntregue}>
          <Ionicons name="checkmark-circle" size={16} color="#155724" style={{marginRight: 4}} />
          <Text style={styles.textoBadge}>Entregue</Text>
        </View>
      </View>
      
      <Text style={styles.descricao}>{item.descricao}</Text>
      
      <View style={styles.cardFooter}>
        
        <Text style={styles.dataPedido}>Entregue em: {item.data_entrega}</Text>
      </View>
    </View>
  );

  return (
    <SafeAreaView style={styles.container}>
      <Text style={styles.tituloTela}>Histórico</Text>

      {loading ? (
        <ActivityIndicator size="large" color="#003366" style={{ flex: 1 }} />
      ) : historico.length === 0 ? (
        <View style={styles.emptyContainer}>
          <Ionicons name="archive-outline" size={60} color="#ccc" />
          <Text style={styles.emptyText}>Nenhum pedido no histórico ainda.</Text>
          <TouchableOpacity style={styles.botaoAtualizar} onPress={carregarHistorico}>
            <Text style={styles.textoBotaoAtualizar}>Atualizar Página</Text>
          </TouchableOpacity>
        </View>
      ) : (
        <FlatList
          data={historico}
          keyExtractor={(item) => item.idpedidos.toString()}
          renderItem={renderItem}
          contentContainerStyle={styles.lista}
          showsVerticalScrollIndicator={false}
          onRefresh={carregarHistorico}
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
  
  card: { backgroundColor: '#FFF', borderRadius: 12, padding: 16, marginBottom: 15, elevation: 2, shadowColor: '#000', shadowOffset: { width: 0, height: 1 }, shadowOpacity: 0.1, shadowRadius: 2 },
  cardHeader: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center', marginBottom: 10 },
  tituloPedido: { fontSize: 18, fontWeight: 'bold', color: '#555' },
  
  badgeEntregue: { flexDirection: 'row', alignItems: 'center', backgroundColor: '#D4EDDA', paddingHorizontal: 8, paddingVertical: 4, borderRadius: 12 },
  textoBadge: { fontSize: 12, fontWeight: 'bold', color: '#155724' },
  
  descricao: { fontSize: 16, color: '#666', marginBottom: 15, fontStyle: 'italic' },
  
  cardFooter: { borderTopWidth: 1, borderTopColor: '#EEE', paddingTop: 10, alignItems: 'flex-start' },
  dataPedido: { fontSize: 14, color: '#999' },
  
  emptyContainer: { flex: 1, justifyContent: 'center', alignItems: 'center' },
  emptyText: { fontSize: 16, color: '#777', marginTop: 15, marginBottom: 20 },
  botaoAtualizar: { backgroundColor: '#003366', paddingVertical: 10, paddingHorizontal: 20, borderRadius: 8 },
  textoBotaoAtualizar: { color: '#FFF', fontWeight: 'bold' }
});