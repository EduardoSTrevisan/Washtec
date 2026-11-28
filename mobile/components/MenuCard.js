import React from 'react';
import { TouchableOpacity, Text, StyleSheet } from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { theme } from '../theme';

export default function MenuCard({ title, icon, isHighlight, onPress }) {
  return (
    <TouchableOpacity 
      style={[styles.card, isHighlight ? styles.cardHighlight : null]} 
      onPress={onPress}
    >
      <Ionicons 
        name={icon} 
        size={36} 
        color={isHighlight ? '#FFFFFF' : theme.colors.primaryDark} 
      />
      <Text style={[styles.title, isHighlight ? styles.titleHighlight : null]}>
        {title}
      </Text>
      
      
      {title === 'Agendamentos' && (
        <Text style={styles.textoAgendamento}>
          Entrega e coleta
        </Text>
      )}
      
    </TouchableOpacity>
  );
}

const styles = StyleSheet.create({
  card: {
    width: '47%',
    backgroundColor: theme.colors.card,
    padding: 15,
    borderRadius: 16,
    alignItems: 'center',
    justifyContent: 'center',
    marginBottom: 15,
    elevation: 3,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.1,
    shadowRadius: 4,
  },
  cardHighlight: {
    backgroundColor: theme.colors.accentOrange,
  },
  title: {
    fontSize: 14,
    fontWeight: 'bold',
    color: theme.colors.textDark,
    marginTop: 12,
    textAlign: 'center',
  },
  titleHighlight: {
    color: '#FFFFFF',
  },
  
  textoAgendamento: {
    fontSize: 11,
    color: '#FFEBE0', 
    marginTop: 4,
    textAlign: 'center',
  }
});