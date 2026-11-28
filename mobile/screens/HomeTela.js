import React, { useState, useCallback } from 'react';
import { View, Text, StyleSheet, StatusBar, TouchableOpacity, ScrollView, ActivityIndicator, RefreshControl } from 'react-native';
import { useFocusEffect } from '@react-navigation/native'; 
import AsyncStorage from '@react-native-async-storage/async-storage'; 
import { Ionicons } from '@expo/vector-icons';
import MenuCard from '../components/MenuCard';
import { theme } from '../theme';
import { SafeAreaView } from 'react-native-safe-area-context';
// Endereco do servidor (o IP fica so no arquivo src/config.js)
import { API_URL } from '../src/config';
// Funcao que manda para o PostgreSQL os agendamentos que ficaram so no celular
import { sincronizarAgendamentos } from '../src/sincronizarAgendamentos';

const menuItems = [
  { id: '1', title: 'Perfil', icon: 'person-outline', route: 'Perfil' },
  { id: '2', title: 'Minhas Roupas', icon: 'shirt-outline', route: 'Roupas' },
  { id: '3', title: 'Serviços', icon: 'water-outline', route: 'Servicos' },
  { id: '4', title: 'Histórico', icon: 'time-outline', route: 'Historico' },
  { id: '5', title: 'Avaliação', icon: 'star-outline', route: 'Avaliacao' },
  { id: '6', title: 'Agendamentos', icon: 'calendar-outline', isHighlight: true, route: 'Agendamentos' },
];

export default function HomeScreen({ navigation }) {
  const [nomeUsuario, setNomeUsuario] = useState('');
  const [agendamentos, setAgendamentos] = useState([]);
  const [loadingAgenda, setLoadingAgenda] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  
  
  const [pedidosProntos, setPedidosProntos] = useState([]);

  useFocusEffect(
    useCallback(() => {
      const carregarDados = async () => {
        try {
          const userDataString = await AsyncStorage.getItem('washtec_user');
          if (userDataString !== null) {
            const userData = JSON.parse(userDataString);
            setNomeUsuario(userData.nome);

            // Toda vez que a Home abre, tenta mandar para o PostgreSQL
            // os agendamentos que ficaram guardados so no SQLite
            await sincronizarAgendamentos();

            buscarAgendamentos(userData.id);
            buscarPedidosProntos(userData.id); 
          }
        } catch (error) {
          console.error('Erro ao carregar os dados:', error);
        }
      };

      carregarDados();
    }, [])
  );

  
  const buscarPedidosProntos = async (idUsuario) => {
    try {
      // 
      const urlAPI = API_URL + 'api_pedidos_finalizados.php';
      const resposta = await fetch(urlAPI, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ idusuarios: idUsuario })
      });
      const dados = await resposta.json();
      if (!dados.erro) {
        setPedidosProntos(dados.pedidos);
      }
    } catch (error) {
      console.error('Erro ao buscar pedidos prontos:', error);
    }
  };

  const buscarAgendamentos = async (idUsuario) => {
    setLoadingAgenda(true);
    try {
      //
      const urlAPI = API_URL + 'api_meus_agendamentos.php';
      const resposta = await fetch(urlAPI, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ idusuarios: idUsuario })
      });
      const dados = await resposta.json();
      if (dados.erro === false) {
        setAgendamentos(dados.agendamentos);
      }
    } catch (error) {
      console.error('Erro na API de agendamentos:', error);
    } finally {
      setLoadingAgenda(false);
    }
  };

  const onRefresh = useCallback(async () => {
    setRefreshing(true);
    try {
      const userDataString = await AsyncStorage.getItem('washtec_user');
      if (userDataString !== null) {
        const userData = JSON.parse(userDataString);
        await buscarAgendamentos(userData.id);
        await buscarPedidosProntos(userData.id);
      }
    } catch (error) {
      console.error(error);
    } finally {
      setRefreshing(false);
    }
  }, []);

  const handleLogout = () => {
    navigation.replace('Login');
  };

  const getStatusColor = (status) => {
    const s = status ? status.toLowerCase() : '';
    if (s === 'confirmado') return '#28a745'; 
    if (s === 'cancelado') return '#FF4C4C'; 
    return '#FF9800'; 
  };

  return (
    <SafeAreaView style={styles.container}>
      <StatusBar barStyle="light-content" backgroundColor={theme.colors.primaryDark} />
      
      <ScrollView 
        showsVerticalScrollIndicator={false} 
        contentContainerStyle={styles.scrollContent}
        refreshControl={
          <RefreshControl refreshing={refreshing} onRefresh={onRefresh} colors={[theme.colors.primaryDark]} />
        }
      >
        
        <View style={styles.header}>
          <Text style={styles.titleHeader}>Olá, {nomeUsuario || 'Cliente'}!</Text>
          <Text style={styles.subtitleHeader}>O que você deseja fazer hoje?</Text>
        </View>

        
        {pedidosProntos.length > 0 && (
          <TouchableOpacity 
            style={styles.alertaBanner} 
            onPress={() => navigation.navigate('Agendamentos')}
            activeOpacity={0.8}
          >
            <View style={styles.alertaIcone}>
              <Ionicons name="notifications" size={26} color="#FFF" />
            </View>
            <View style={styles.alertaTextos}>
              <Text style={styles.alertaTitulo}>Suas roupas estão prontas!</Text>
              <Text style={styles.alertaSubtitulo}>
                Você tem {pedidosProntos.length} pedido(s) aguardando. Toque aqui para agendar a entrega.
              </Text>
            </View>
            <Ionicons name="chevron-forward" size={24} color="#FFF" />
          </TouchableOpacity>
        )}

        <View style={styles.gridContainer}>
          {menuItems.map((item) => (
            <MenuCard 
              key={item.id}
              title={item.title}
              subtitle={item.subtitle}
              icon={item.icon}
              isHighlight={item.isHighlight}
              onPress={() => navigation.navigate(item.route)}
            />
          ))}
        </View>

        <View style={styles.agendaSection}>
          <Text style={styles.agendaTitle}>Meus Agendamentos</Text>
          
          {loadingAgenda ? (
            <ActivityIndicator size="small" color={theme.colors.primaryDark} />
          ) : agendamentos.length === 0 ? (
            <View style={styles.agendaEmpty}>
              <Text style={styles.agendaEmptyText}>Você não tem agendamentos ativos.</Text>
            </View>
          ) : (
            agendamentos.map((agenda) => (
              <View key={agenda.idagendamento} style={styles.agendaCard}>
                <View style={styles.agendaRow}>
                  <View style={styles.agendaIcon}>
                    <Ionicons 
                      name={agenda.tipo_agendamento === 'Coleta' ? "cube-outline" : "paper-plane-outline"} 
                      size={20} 
                      color={theme.colors.primaryDark} 
                    />
                  </View>
                  <View style={styles.agendaInfo}>
                    <Text style={styles.agendaTipo}>{agenda.tipo_agendamento}</Text>
                    <Text style={styles.agendaData}>{agenda.data_formatada}</Text>
                  </View>
                  <View style={styles.agendaStatusContainer}>
                    <View style={[styles.statusDot, { backgroundColor: getStatusColor(agenda.status_agendamento) }]} />
                    <Text style={[styles.agendaStatusText, { color: getStatusColor(agenda.status_agendamento) }]}>
                      {agenda.status_agendamento}
                    </Text>
                  </View>
                </View>
              </View>
            ))
          )}
        </View>

        <TouchableOpacity style={styles.logoutButton} onPress={handleLogout}>
          <Ionicons name="log-out-outline" size={22} color="#FFF" style={styles.logoutIcon} />
          <Text style={styles.logoutText}>Sair do Aplicativo</Text>
        </TouchableOpacity>

      </ScrollView>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: theme.colors.background },
  scrollContent: { paddingBottom: 30 },
  header: { backgroundColor: theme.colors.primaryDark, paddingHorizontal: 20, paddingTop: 40, paddingBottom: 30, borderBottomLeftRadius: 20, borderBottomRightRadius: 20, marginBottom: 20 },
  titleHeader: { fontSize: 26, fontWeight: 'bold', color: '#FFFFFF' },
  subtitleHeader: { fontSize: 16, color: '#E0E5EC', marginTop: 5 },
  
  
  alertaBanner: {
    backgroundColor: '#28a745', 
    marginHorizontal: 20,
    marginBottom: 20,
    borderRadius: 12,
    padding: 15,
    flexDirection: 'row',
    alignItems: 'center',
    elevation: 4,
    shadowColor: '#28a745',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.3,
    shadowRadius: 4,
  },
  alertaIcone: { backgroundColor: 'rgba(255,255,255,0.2)', padding: 10, borderRadius: 10, marginRight: 15 },
  alertaTextos: { flex: 1 },
  alertaTitulo: { color: '#FFF', fontSize: 16, fontWeight: 'bold', marginBottom: 2 },
  alertaSubtitulo: { color: '#E8F5E9', fontSize: 13, lineHeight: 18 },

  gridContainer: { flexDirection: 'row', flexWrap: 'wrap', justifyContent: 'space-between', paddingHorizontal: 20 },
  
  agendaSection: { paddingHorizontal: 20, marginTop: 10, marginBottom: 10 },
  agendaTitle: { fontSize: 18, fontWeight: 'bold', color: theme.colors.primaryDark, marginBottom: 15 },
  agendaEmpty: { backgroundColor: theme.colors.card, padding: 20, borderRadius: 12, alignItems: 'center', borderWidth: 1, borderColor: '#E0E5EC', borderStyle: 'dashed' },
  agendaEmptyText: { color: '#777', fontSize: 15 },
  agendaCard: { backgroundColor: '#FFF', borderRadius: 12, padding: 15, marginBottom: 10, elevation: 2, shadowColor: '#000', shadowOffset: { width: 0, height: 1 }, shadowOpacity: 0.1, shadowRadius: 2 },
  agendaRow: { flexDirection: 'row', alignItems: 'center', justifyContent: 'space-between' },
  agendaIcon: { backgroundColor: '#F0F4F8', width: 40, height: 40, borderRadius: 20, justifyContent: 'center', alignItems: 'center', marginRight: 15 },
  agendaInfo: { flex: 1 },
  agendaTipo: { fontSize: 16, fontWeight: 'bold', color: '#333' },
  agendaData: { fontSize: 14, color: '#666', marginTop: 2 },
  agendaStatusContainer: { alignItems: 'flex-end', flexDirection: 'row' },
  statusDot: { width: 8, height: 8, borderRadius: 4, marginRight: 6, marginTop: 2 },
  agendaStatusText: { fontSize: 13, fontWeight: 'bold' },

  logoutButton: {
    backgroundColor: '#FF4C4C',
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    marginHorizontal: 20,
    marginTop: 20,
    height: 55,
    borderRadius: 12,
    elevation: 3,
  },
  logoutIcon: { marginRight: 8 },
  logoutText: { color: '#FFF', fontSize: 16, fontWeight: 'bold' },
});