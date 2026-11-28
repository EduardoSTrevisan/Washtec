import React, { useState } from 'react';

import { 
  View, 
  Text, 
  StyleSheet, 
  TextInput, 
  TouchableOpacity, 
 
  KeyboardAvoidingView, 
  Platform 
} from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import AsyncStorage from '@react-native-async-storage/async-storage'; 
import { theme } from '../theme';
import { SafeAreaView } from 'react-native-safe-area-context';
// Endereco do servidor (o IP fica so no arquivo src/config.js)
import { API_URL } from '../src/config';

export default function LoginTela({ navigation }) {
  const [email, setEmail] = useState('');
  const [senha, setSenha] = useState('');


  const handleLogin = async () => {
    if (email === '' || senha === '') {
      alert('Por favor, preencha email e senha.');
      return;
    }

    try {
      //
      const urlAPI = API_URL + 'api_login.php';

      const resposta = await fetch(urlAPI, {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({
          email: email.toLowerCase(),
          senha: senha
        })
      });

      const dados = await resposta.json();

      if (dados.erro === false) {
        
        await AsyncStorage.setItem('washtec_user', JSON.stringify(dados.usuario));
        
        setEmail('');
        setSenha('');
        navigation.replace('Home');
      } else {
        
        alert(dados.mensagem);
      }

    } catch (error) {
      alert('Erro de conexão. Verifique se o servidor WAMP está rodando e se o IP está correto.');
      console.error('Erro no Fetch:', error);
    }
  };

  return (
    <SafeAreaView style={styles.container}>
      <KeyboardAvoidingView 
        behavior={Platform.OS === 'ios' ? 'padding' : 'height'} 
        style={styles.keyboardView}
      >
        <View style={styles.content}>
          
          <View style={styles.logoContainer}>
            <Ionicons name="water" size={80} color="#FFF" />
            <Text style={styles.appName}>Washtec Mococa</Text>
            <Text style={styles.subtitle}>Sua lavanderia na palma da mão</Text>
          </View>

          <View style={styles.formContainer}>
            <View style={styles.inputContainer}>
              <Ionicons name="mail-outline" size={20} color="#FFF" style={styles.icon} />
              <TextInput
                style={styles.input}
                placeholder="E-mail"
                placeholderTextColor="#A0C0E0"
                keyboardType="email-address"
                autoCapitalize="none"
                value={email}
                onChangeText={setEmail}
              />
            </View>

            <View style={styles.inputContainer}>
              <Ionicons name="lock-closed-outline" size={20} color="#FFF" style={styles.icon} />
              <TextInput
                style={styles.input}
                placeholder="Senha"
                placeholderTextColor="#A0C0E0"
                secureTextEntry
                value={senha}
                onChangeText={setSenha}
              />
            </View>

            <TouchableOpacity style={styles.loginButton} onPress={handleLogin}>
              <Text style={styles.loginButtonText}>Entrar</Text>
            </TouchableOpacity>
          </View>

          <View style={styles.footer}>
            <Text style={styles.footerText}>Ainda não tem uma conta?</Text>
            <TouchableOpacity onPress={() => navigation.navigate('Cadastro')}>
              <Text style={styles.registerText}> Cadastre-se aqui</Text>
            </TouchableOpacity>
          </View>

        </View>
      </KeyboardAvoidingView>
    </SafeAreaView>
  );
}


const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: theme.colors.primaryDark },
  keyboardView: { flex: 1 },
  content: { flex: 1, justifyContent: 'center', padding: 25 },
  logoContainer: { alignItems: 'center', marginBottom: 50 },
  appName: { fontSize: 36, fontWeight: 'bold', color: '#FFF', marginTop: 10 },
  subtitle: { fontSize: 16, color: '#E0E5EC', marginTop: 5 },
  formContainer: { width: '100%' },
  inputContainer: { flexDirection: 'row', alignItems: 'center', backgroundColor: 'rgba(255, 255, 255, 0.15)', borderRadius: 12, borderWidth: 1, borderColor: 'rgba(255, 255, 255, 0.3)', paddingHorizontal: 15, height: 55, marginBottom: 15 },
  icon: { marginRight: 10 },
  input: { flex: 1, fontSize: 16, color: '#FFF' },
  loginButton: { backgroundColor: theme.colors.accentOrange, height: 55, borderRadius: 12, justifyContent: 'center', alignItems: 'center', marginTop: 10, elevation: 3 },
  loginButtonText: { color: '#FFF', fontSize: 18, fontWeight: 'bold' },
  footer: { flexDirection: 'row', justifyContent: 'center', marginTop: 40 },
  footerText: { color: '#E0E5EC', fontSize: 15 },
  registerText: { color: theme.colors.accentOrange, fontSize: 15, fontWeight: 'bold' },
});