import React, { useState } from 'react';
import { 
  View, Text, StyleSheet, TextInput, TouchableOpacity, ScrollView, 
  KeyboardAvoidingView, Platform, Switch 
} from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { theme } from '../theme';
import { SafeAreaView } from 'react-native-safe-area-context';
// Endereco do servidor (o IP fica so no arquivo src/config.js)
import { API_URL } from '../src/config';

export default function CadastroTela({ navigation }) {
  const [nome, setNome] = useState('');
  const [cpf, setCpf] = useState('');
  const [telefone, setTelefone] = useState('');
  const [email, setEmail] = useState('');
  const [senha, setSenha] = useState('');
  const [cpfValido, setCpfValido] = useState(true);
  
  
  const [querEntrega, setQuerEntrega] = useState(true);

  const aplicarMascaraCPF = (texto) => {
    const textoLimpo = texto.replace(/\D/g, '');
    let textoFormatado = textoLimpo;
    if (textoLimpo.length > 9) textoFormatado = textoLimpo.replace(/(\d{3})(\d{3})(\d{3})(\d{1,2})/, '$1.$2.$3-$4');
    else if (textoLimpo.length > 6) textoFormatado = textoLimpo.replace(/(\d{3})(\d{3})(\d{1,3})/, '$1.$2.$3');
    else if (textoLimpo.length > 3) textoFormatado = textoLimpo.replace(/(\d{3})(\d{1,3})/, '$1.$2');
    setCpf(textoFormatado);
  };

  const validarCPF = (cpfParaTestar) => {
    let strCPF = cpfParaTestar.replace(/[^\d]+/g, '');
    let soma = 0, resto;
    if (strCPF == "00000000000" || strCPF.length !== 11) { setCpfValido(false); return false; }
    for (let i = 1; i <= 9; i++) soma = soma + parseInt(strCPF.substring(i - 1, i)) * (11 - i);
    resto = (soma * 10) % 11;
    if ((resto == 10) || (resto == 11)) resto = 0;
    if (resto != parseInt(strCPF.substring(9, 10))) { setCpfValido(false); return false; }
    soma = 0;
    for (let i = 1; i <= 10; i++) soma = soma + parseInt(strCPF.substring(i - 1, i)) * (12 - i);
    resto = (soma * 10) % 11;
    if ((resto == 10) || (resto == 11)) resto = 0;
    if (resto != parseInt(strCPF.substring(10, 11))) { setCpfValido(false); return false; }
    setCpfValido(true);
    return true;
  };

  const handleCadastrar = async () => {
    if (!validarCPF(cpf)) {
      alert('Ops! O CPF digitado é inválido. Verifique os números.');
      return;
    }
    if (!nome || !email || !senha || !telefone) {
      alert('Por favor, preencha todos os campos obrigatórios.');
      return;
    }

    try {
      const urlAPI = API_URL + 'api_cadastro.php';

      const resposta = await fetch(urlAPI, {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'Content-Type': 'application/json' },
        body: JSON.stringify({
          nome: nome,
          cpf: cpf,
          telefone: telefone,
          email: email.toLowerCase(),
          senha: senha,
          quer_entrega: querEntrega
        })
      });

      const dados = await resposta.json();

      if (dados.erro === false) {
        alert('Conta criada com sucesso! Você já pode fazer login.');
        navigation.navigate('Login');
      } else {
        alert(dados.mensagem);
      }
    } catch (error) {
      alert('Erro ao salvar os dados. Verifique sua conexão com o servidor WAMP.');
      console.error(error);
    }
  };

  return (
    <SafeAreaView style={styles.container}>
      <KeyboardAvoidingView behavior={Platform.OS === 'ios' ? 'padding' : 'height'} style={{ flex: 1 }}>
        <ScrollView showsVerticalScrollIndicator={false} contentContainerStyle={styles.scrollContent}>
          
          <View style={styles.header}>
            <View style={styles.iconContainer}>
              <Ionicons name="person-add" size={45} color={theme.colors.primaryDark} />
            </View>
            <Text style={styles.title}>Crie sua Conta</Text>
            <Text style={styles.subtitle}>Preencha seus dados para começar</Text>
          </View>

          <View style={styles.card}>
            <Text style={styles.label}>Nome Completo</Text>
            <View style={styles.inputContainer}>
              <TextInput style={styles.input} placeholder="Digite seu nome" value={nome} onChangeText={setNome} />
            </View>

            <Text style={styles.label}>CPF</Text>
            <View style={[styles.inputContainer, !cpfValido && styles.inputError]}>
              <TextInput style={styles.input} placeholder="000.000.000-00" keyboardType="numeric" value={cpf} onChangeText={aplicarMascaraCPF} onBlur={() => validarCPF(cpf)} maxLength={14} />
            </View>
            {!cpfValido && <Text style={styles.errorText}>CPF inválido</Text>}

            <Text style={styles.label}>Telefone</Text>
            <View style={styles.inputContainer}>
              <TextInput style={styles.input} placeholder="(00) 00000-0000" keyboardType="numeric" value={telefone} onChangeText={setTelefone} />
            </View>

            <Text style={styles.label}>E-mail</Text>
            <View style={styles.inputContainer}>
              <TextInput style={styles.input} placeholder="seuemail@exemplo.com" keyboardType="email-address" autoCapitalize="none" value={email} onChangeText={setEmail} />
            </View>

            <Text style={styles.label}>Senha</Text>
            <View style={styles.inputContainer}>
              <TextInput style={styles.input} placeholder="********" secureTextEntry={true} value={senha} onChangeText={setSenha} />
            </View>

            {/* SEÇÃO DA PREFERÊNCIA DE ENTREGA */}
            <View style={styles.switchContainer}>
              <Text style={styles.switchLabel}>Desejo receber minhas roupas prontas em casa (Delivery)</Text>
              <Switch 
                value={querEntrega} 
                onValueChange={setQuerEntrega} 
                trackColor={{ false: '#767577', true: theme.colors.primaryDark }}
                thumbColor={querEntrega ? '#FFF' : '#f4f3f4'}
              />
            </View>

          </View>

          <TouchableOpacity style={styles.button} onPress={handleCadastrar}>
            <Text style={styles.buttonText}>Cadastrar</Text>
          </TouchableOpacity>

        </ScrollView>
      </KeyboardAvoidingView>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: theme.colors.background },
  scrollContent: { padding: 20 },
  header: { alignItems: 'center', marginBottom: 25, marginTop: 10 },
  iconContainer: { width: 90, height: 90, borderRadius: 45, backgroundColor: '#E0E5EC', justifyContent: 'center', alignItems: 'center', marginBottom: 15 },
  title: { fontSize: 24, fontWeight: 'bold', color: theme.colors.primaryDark },
  subtitle: { fontSize: 15, color: theme.colors.textMuted, marginTop: 5 },
  card: { backgroundColor: theme.colors.card, borderRadius: 16, padding: 20, elevation: 3 },
  label: { fontSize: 14, fontWeight: 'bold', color: theme.colors.textDark, marginBottom: 8, marginTop: 15 },
  inputContainer: { backgroundColor: '#F8F9FA', borderRadius: 10, borderWidth: 1, borderColor: '#E0E5EC', paddingHorizontal: 15, height: 50, justifyContent: 'center' },
  inputError: { borderColor: '#FF4C4C', borderWidth: 1.5 },
  errorText: { color: '#FF4C4C', fontSize: 12, marginTop: 4, marginLeft: 5 },
  input: { fontSize: 16, color: theme.colors.textDark },
  switchContainer: { flexDirection: 'row', alignItems: 'center', justifyContent: 'space-between', marginTop: 25, paddingHorizontal: 5, borderTopWidth: 1, borderTopColor: '#EEE', paddingTop: 15 },
  switchLabel: { flex: 1, fontSize: 14, color: theme.colors.textDark, fontWeight: 'bold', paddingRight: 10 },
  button: { backgroundColor: theme.colors.primaryDark, height: 55, borderRadius: 12, justifyContent: 'center', alignItems: 'center', marginTop: 30, elevation: 4 },
  buttonText: { color: '#FFFFFF', fontSize: 16, fontWeight: 'bold' },
});