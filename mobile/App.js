import React, { useEffect } from 'react';
import { criarTabelas } from './src/database';
import { NavigationContainer } from '@react-navigation/native';
import { createNativeStackNavigator } from '@react-navigation/native-stack';
import { theme } from './theme';


import LoginScreen from './screens/LoginTela';
import CadastroScreen from './screens/CadastroTela';
import HomeScreen from './screens/HomeTela';
import AgendamentosScreen from './screens/AgendamentosTela';
import RoupasScreen from './screens/RoupasTela';
import PerfilScreen from './screens/PerfilTela';
import ServicosScreen from './screens/ServicosTela';
import HistoricoScreen from './screens/HistoricoTela';
import AvaliacaoScreen from './screens/AvaliacaoTela';

const Stack = createNativeStackNavigator();

export default function App() {

  // Quando o app abre, cria as tabelas do SQLite (so na primeira vez)
  useEffect(() => {
    criarTabelas();
  }, []);

  return (
    <NavigationContainer>
      <Stack.Navigator 
        initialRouteName="Login"
        screenOptions={{
          headerStyle: { backgroundColor: theme.colors.primaryDark },
          headerTintColor: '#fff',
          headerTitleStyle: { fontWeight: 'bold' },
        }}
      >
        {/* Adicionando as novas telas */}
        <Stack.Screen 
          name="Login" 
          component={LoginScreen} 
          options={{ headerShown: false }}
        />
        <Stack.Screen 
          name="Cadastro" 
          component={CadastroScreen} 
          options={{ title: 'Criar Conta', headerBackTitleVisible: false }} 
        />
        
        
        <Stack.Screen name="Home" component={HomeScreen} options={{ headerShown: false }} />
        <Stack.Screen name="Agendamentos" component={AgendamentosScreen} options={{ title: 'Agendamento' }} />
        <Stack.Screen name="Roupas" component={RoupasScreen} options={{ title: 'Minhas Roupas' }} />
        <Stack.Screen name="Perfil" component={PerfilScreen} options={{ title: 'Meu Perfil' }} />
        <Stack.Screen name="Servicos" component={ServicosScreen} options={{ title: 'Catálogo de Serviços' }} />
        <Stack.Screen name="Historico" component={HistoricoScreen} options={{ title: 'Histórico de Serviços' }} />
        <Stack.Screen name="Avaliacao" component={AvaliacaoScreen} options={{ title: 'Avaliar Serviço' }} />
      </Stack.Navigator>
    </NavigationContainer>
  );
}