import React from 'react';
import { View, Text, StyleSheet, ScrollView, TouchableOpacity} from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { theme } from '../theme';
import { SafeAreaView } from 'react-native-safe-area-context';


const listaServicos = [
  
  {
    id: '1',
    titulo: 'Lavagem de Edredom',
    descricao: 'Higienização profunda de edredons, cobertores e travesseiros.',
    icone: 'bed-outline',
    preco: 'A partir de R$ 45,00',
  },
  {
    id: '2',
    titulo: 'Lavagem de Tapetes',
    descricao: 'Lavagem, higienização e restauração da trama do seu tapete.',
    icone: 'scan-outline',
    preco: 'Sob orçamento',
  },
  {
    id: '3',
    titulo: 'Tingimento',
    descricao: 'Dê ao seu guarda-roupa um novo visual com mais de 10 cores.',
    icone: 'color-palette-outline',
    preco: 'A partir de R$ 60,00',
  },
  
];

export default function ServicosTela({ navigation }) {
  return (
    <SafeAreaView style={styles.container}>
      <ScrollView showsVerticalScrollIndicator={false} contentContainerStyle={styles.scrollPadding}>
        
        <View style={styles.header}>
          <Text style={styles.title}>Nossos Serviços</Text>
          <Text style={styles.subtitle}>Conheça as soluções da Washtec para cuidar das suas peças.</Text>
        </View>

        {listaServicos.map((servico) => (
          <TouchableOpacity key={servico.id} style={styles.card}>
            <View style={styles.iconContainer}>
              <Ionicons name={servico.icone} size={28} color={theme.colors.primaryLight} />
            </View>
            
            <View style={styles.infoContainer}>
              <Text style={styles.cardTitle}>{servico.titulo}</Text>
              <Text style={styles.cardDescription}>{servico.descricao}</Text>
              <Text style={styles.cardPrice}>{servico.preco}</Text>
            </View>

            <View style={styles.arrowContainer}>
              <Ionicons name="chevron-forward" size={20} color="#C0C0C0" />
            </View>
          </TouchableOpacity>
        ))}

        
        <TouchableOpacity 
          style={styles.actionButton}
          
          onPress={() => navigation.navigate('Agendamentos')} 
        >
          <Text style={styles.actionButtonText}>Quero Agendar uma Coleta</Text>
          <Ionicons name="calendar" size={20} color="#FFF" style={{ marginLeft: 8 }} />
        </TouchableOpacity>

      </ScrollView>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: theme.colors.background },
  scrollPadding: { padding: 20, paddingBottom: 40 },
  header: { marginBottom: 25, marginTop: 10 },
  title: { fontSize: 26, fontWeight: 'bold', color: theme.colors.primaryDark },
  subtitle: { fontSize: 15, color: theme.colors.textMuted, marginTop: 5 },
  card: { flexDirection: 'row', backgroundColor: theme.colors.card, borderRadius: 16, padding: 15, marginBottom: 15, alignItems: 'center', shadowColor: '#000', shadowOffset: { width: 0, height: 2 }, shadowOpacity: 0.05, shadowRadius: 5, elevation: 3 },
  iconContainer: { width: 50, height: 50, borderRadius: 25, backgroundColor: '#F0F4F8', justifyContent: 'center', alignItems: 'center', marginRight: 15 },
  infoContainer: { flex: 1, justifyContent: 'center' },
  cardTitle: { fontSize: 16, fontWeight: 'bold', color: theme.colors.textDark, marginBottom: 4 },
  cardDescription: { fontSize: 13, color: theme.colors.textMuted, lineHeight: 18, marginBottom: 8 },
  cardPrice: { fontSize: 14, fontWeight: '700', color: theme.colors.accentOrange },
  arrowContainer: { paddingLeft: 10 },
  actionButton: { backgroundColor: theme.colors.primaryDark, flexDirection: 'row', height: 55, borderRadius: 12, justifyContent: 'center', alignItems: 'center', marginTop: 20, shadowColor: theme.colors.primaryDark, shadowOffset: { width: 0, height: 4 }, shadowOpacity: 0.2, shadowRadius: 5, elevation: 4 },
  actionButtonText: { color: '#FFFFFF', fontSize: 16, fontWeight: 'bold' },
});