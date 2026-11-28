import React, { useState, useEffect } from 'react';
import { 
  View, Text, StyleSheet, TextInput, TouchableOpacity, ScrollView, 
  KeyboardAvoidingView, Platform, Switch 
} from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import AsyncStorage from '@react-native-async-storage/async-storage';
import { theme } from '../theme';
import { SafeAreaView } from 'react-native-safe-area-context';
// Endereco do servidor (o IP fica so no arquivo src/config.js)
import { API_URL } from '../src/config';

export default function PerfilScreen({ navigation }) {
  const [nome, setNome] = useState('');
  const [cpf, setCpf] = useState('');
  const [telefone, setTelefone] = useState('');
  const [email, setEmail] = useState('');
  const [senha, setSenha] = useState('');
  
  
  const [querEntrega, setQuerEntrega] = useState(true);

  const formatarTelefone = (texto) => {
    if (!texto) return '';
    const limpo = texto.replace(/\D/g, '');
    if (limpo.length > 6) {
      return `(${limpo.substring(0, 2)}) ${limpo.substring(2, 7)}-${limpo.substring(7, 11)}`;
    } else if (limpo.length > 2) {
      return `(${limpo.substring(0, 2)}) ${limpo.substring(2)}`;
    }
    return limpo;
  };

  useEffect(() => {
    const carregarDadosPerfil = async () => {
      try {
        const userDataString = await AsyncStorage.getItem('washtec_user');
        if (userDataString !== null) {
          const userData = JSON.parse(userDataString);
          setNome(userData.nome || '');
          setCpf(userData.cpf || ''); 
          setTelefone(formatarTelefone(userData.telefone || '')); 
          setEmail(userData.email || '');
          setSenha(userData.senha || '');
          
          
          if (userData.quer_entrega !== undefined) {
            setQuerEntrega(userData.quer_entrega);
          }
        }
      } catch (error) {
        console.error('Erro ao carregar dados do perfil:', error);
      }
    };

    carregarDadosPerfil();
  }, []);

  const gerarMascaraLGPD = (cpfOriginal) => {
    if (!cpfOriginal) return '';
    const limpo = cpfOriginal.replace(/\D/g, '');
    if (limpo.length !== 11) return cpfOriginal; 
    return `${limpo.substring(0, 3)}.***.***-${limpo.substring(9, 11)}`;
  };

  const aplicarMascaraTelefone = (texto) => {
    setTelefone(formatarTelefone(texto));
  };

  const handleSalvar = async () => {
    if (!nome || !email || !senha) {
      alert('Por favor, preencha todos os campos obrigatórios.');
      return;
    }

    try {
      const usuarioString = await AsyncStorage.getItem('washtec_user');
      const usuarioAtual = JSON.parse(usuarioString);

      if (!usuarioAtual || !usuarioAtual.id) {
        alert('Erro de sessão. Faça login novamente.');
        return;
      }

      //
      const urlAPI = API_URL + 'api_editar_perfil.php';

      const resposta = await fetch(urlAPI, {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({
          idusuarios: usuarioAtual.id,
          nome: nome,
          telefone: telefone,
          email: email.toLowerCase(),
          senha: senha,
          quer_entrega: querEntrega
        })
      });

      const dadosRetorno = await resposta.json();

      if (dadosRetorno.erro === false) {
        
        const dadosAtualizados = {
          ...usuarioAtual,
          nome: nome,
          telefone: telefone,
          email: email.toLowerCase(),
          senha: senha,
          quer_entrega: querEntrega
        };

        await AsyncStorage.setItem('washtec_user', JSON.stringify(dadosAtualizados));

        alert('Perfil atualizado com sucesso!');
        navigation.navigate('Home');
      } else {
        alert(dadosRetorno.mensagem);
      }

    } catch (error) {
      alert('Erro de conexão com o servidor. Tente novamente.');
      console.error(error);
    }
  };

  return (
    <SafeAreaView style={styles.container}>
      <KeyboardAvoidingView behavior={Platform.OS === 'ios' ? 'padding' : 'height'} style={{ flex: 1 }}>
        <ScrollView showsVerticalScrollIndicator={false} contentContainerStyle={styles.scrollContent}>
          
          <View style={styles.header}>
            <View style={styles.avatarContainer}>
              <Ionicons name="person" size={50} color={theme.colors.primaryDark} />
            </View>
            <Text style={styles.title}>{nome ? nome : 'Meu Perfil'}</Text>
          </View>

          <View style={styles.card}>
            <Text style={styles.label}>Nome Completo</Text>
            <View style={styles.inputContainer}>
              <TextInput style={styles.input} placeholder="Digite seu nome" value={nome} onChangeText={setNome} />
            </View>

            <Text style={styles.label}>CPF (Não alterável)</Text>
            <View style={[styles.inputContainer, styles.inputDesabilitado]}>
              <TextInput style={[styles.input, styles.textoDesabilitado]} value={gerarMascaraLGPD(cpf)} editable={false} />
            </View>

            <Text style={styles.label}>Telefone</Text>
            <View style={styles.inputContainer}>
              <TextInput style={styles.input} placeholder="(00) 00000-0000" keyboardType="numeric" value={telefone} onChangeText={aplicarMascaraTelefone} maxLength={15} />
            </View>

            <Text style={styles.label}>E-mail (Login)</Text>
            <View style={styles.inputContainer}>
              <TextInput style={styles.input} placeholder="seuemail@exemplo.com" keyboardType="email-address" autoCapitalize="none" value={email} onChangeText={setEmail} />
            </View>

            <Text style={styles.label}>Senha</Text>
            <View style={styles.inputContainer}>
              <TextInput style={styles.input} placeholder="********" secureTextEntry={true} value={senha} onChangeText={setSenha} />
            </View>

            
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

          <TouchableOpacity style={styles.button} onPress={handleSalvar}>
            <Text style={styles.buttonText}>Salvar Alterações</Text>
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
  avatarContainer: { width: 100, height: 100, borderRadius: 50, backgroundColor: '#E0E5EC', justifyContent: 'center', alignItems: 'center', marginBottom: 15 },
  title: { fontSize: 24, fontWeight: 'bold', color: theme.colors.primaryDark, textAlign: 'center' },
  card: { backgroundColor: theme.colors.card, borderRadius: 16, padding: 20, elevation: 3 },
  label: { fontSize: 14, fontWeight: 'bold', color: theme.colors.textDark, marginBottom: 8, marginTop: 15 },
  inputContainer: { backgroundColor: '#F8F9FA', borderRadius: 10, borderWidth: 1, borderColor: '#E0E5EC', paddingHorizontal: 15, height: 50, justifyContent: 'center' },
  input: { fontSize: 16, color: theme.colors.textDark },
  
  
  switchContainer: { flexDirection: 'row', alignItems: 'center', justifyContent: 'space-between', marginTop: 25, paddingHorizontal: 5, borderTopWidth: 1, borderTopColor: '#EEE', paddingTop: 15 },
  switchLabel: { flex: 1, fontSize: 14, color: theme.colors.textDark, fontWeight: 'bold', paddingRight: 10 },

  button: { backgroundColor: theme.colors.primaryDark, height: 55, borderRadius: 12, justifyContent: 'center', alignItems: 'center', marginTop: 30, elevation: 4 },
  buttonText: { color: '#FFFFFF', fontSize: 16, fontWeight: 'bold' },
  inputDesabilitado: { backgroundColor: '#E9ECEF', borderColor: '#CED4DA' },
  textoDesabilitado: { color: '#6C757D' }
});