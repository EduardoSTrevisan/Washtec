import React, { useState } from 'react';
import { View, Text, StyleSheet, TextInput, TouchableOpacity, ScrollView,  KeyboardAvoidingView, Platform } from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { theme } from '../theme';
import { SafeAreaView } from 'react-native-safe-area-context';

export default function AvaliacaoTela({ navigation }) {
  const [nota, setNota] = useState(0);
  const [comentario, setComentario] = useState('');

  
  const estrelas = [1, 2, 3, 4, 5];

  const handleEnviar = () => {
    if (nota === 0) {
      alert('Por favor, selecione pelo menos uma estrela para avaliar.');
      return;
    }
    alert(`Obrigado pela avaliação de ${nota} estrelas! Seu feedback é muito importante para a Washtec.`);
    navigation.navigate('Home'); 
  };

  return (
    <SafeAreaView style={styles.container}>
      <KeyboardAvoidingView 
        style={{ flex: 1 }} 
        behavior={Platform.OS === "ios" ? "padding" : "height"}
      >
        <ScrollView showsVerticalScrollIndicator={false} contentContainerStyle={styles.scrollPadding}>

          <View style={styles.header}>
            <View style={styles.iconCircle}>
              <Ionicons name="heart" size={40} color={theme.colors.accentOrange} />
            </View>
            <Text style={styles.title}>Avalie nosso serviço</Text>
            <Text style={styles.subtitle}>Como foi sua última experiência com a lavagem das suas roupas?</Text>
          </View>

          <View style={styles.card}>
            
            
            <Text style={styles.label}>Sua Nota</Text>
            <View style={styles.starsContainer}>
              {estrelas.map((estrela) => (
                <TouchableOpacity key={estrela} onPress={() => setNota(estrela)}>
                  <Ionicons 
                    name={estrela <= nota ? "star" : "star-outline"} 
                    size={45} 
                    color={theme.colors.accentOrange} 
                    style={styles.starSpacing}
                  />
                </TouchableOpacity>
              ))}
            </View>

            
            <Text style={styles.label}>Deixe um comentário (opcional)</Text>
            <View style={styles.inputContainer}>
              <TextInput
                style={styles.textInput}
                placeholder="Ex: As roupas voltaram muito cheirosas e bem passadas!"
                placeholderTextColor="#999"
                multiline={true}
                numberOfLines={4}
                value={comentario}
                onChangeText={setComentario}
                textAlignVertical="top" 
              />
            </View>

          </View>

          
          <TouchableOpacity style={styles.buttonSubmit} onPress={handleEnviar}>
            <Text style={styles.buttonSubmitText}>Enviar Avaliação</Text>
            <Ionicons name="send" size={18} color="#FFF" style={{ marginLeft: 8 }} />
          </TouchableOpacity>

        </ScrollView>
      </KeyboardAvoidingView>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: theme.colors.background },
  scrollPadding: { padding: 20 },
  header: { alignItems: 'center', marginTop: 20, marginBottom: 30 },
  iconCircle: { width: 80, height: 80, borderRadius: 40, backgroundColor: '#FFEBE0', justifyContent: 'center', alignItems: 'center', marginBottom: 15 },
  title: { fontSize: 26, fontWeight: 'bold', color: theme.colors.primaryDark },
  subtitle: { fontSize: 15, color: theme.colors.textMuted, textAlign: 'center', marginTop: 8, paddingHorizontal: 20 },
  card: { backgroundColor: theme.colors.card, borderRadius: 16, padding: 20, marginBottom: 25, shadowColor: '#000', shadowOffset: { width: 0, height: 2 }, shadowOpacity: 0.05, shadowRadius: 5, elevation: 3 },
  label: { fontSize: 16, fontWeight: 'bold', color: theme.colors.textDark, marginBottom: 15, textAlign: 'center' },
  starsContainer: { flexDirection: 'row', justifyContent: 'center', marginBottom: 30 },
  starSpacing: { marginHorizontal: 5 },
  inputContainer: { backgroundColor: '#F8F9FA', borderRadius: 12, borderWidth: 1, borderColor: '#E0E5EC', padding: 15, minHeight: 100 },
  textInput: { flex: 1, fontSize: 15, color: theme.colors.textDark },
  buttonSubmit: { backgroundColor: theme.colors.primaryDark, flexDirection: 'row', height: 60, borderRadius: 15, justifyContent: 'center', alignItems: 'center', shadowColor: theme.colors.primaryDark, shadowOffset: { width: 0, height: 4 }, shadowOpacity: 0.3, shadowRadius: 5, elevation: 5 },
  buttonSubmitText: { color: '#FFF', fontSize: 18, fontWeight: 'bold' },
});