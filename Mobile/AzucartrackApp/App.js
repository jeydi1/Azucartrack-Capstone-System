import { StatusBar } from 'expo-status-bar';
import { useState } from 'react';
import {
  ActivityIndicator,
  Alert,
  Pressable,
  SafeAreaView,
  ScrollView,
  StyleSheet,
  Text,
  TextInput,
  View,
} from 'react-native';
import { API_BASE_URL } from './src/config';

export default function App() {
  const [screen, setScreen] = useState('login');
  const [login, setLogin] = useState('worker');
  const [password, setPassword] = useState('worker123');
  const [token, setToken] = useState(null);
  const [dashboard, setDashboard] = useState(null);
  const [loading, setLoading] = useState(false);

  const request = async (path, options = {}) => {
    const response = await fetch(`${API_BASE_URL}${path}`, {
      ...options,
      headers: {
        Accept: 'application/json',
        'Content-Type': 'application/json',
        ...(token ? { Authorization: `Bearer ${token}` } : {}),
        ...(options.headers || {}),
      },
    });

    const data = await response.json().catch(() => ({}));

    if (!response.ok) {
      const message = data.message || data.errors?.login?.[0] || 'Request failed.';
      throw new Error(message);
    }

    return data;
  };

  const handleLogin = async () => {
    setLoading(true);

    try {
      const data = await request('/mobile/login', {
        method: 'POST',
        body: JSON.stringify({ login, password }),
      });

      setToken(data.token);

      const dashboardResponse = await fetch(`${API_BASE_URL}/mobile/farm-worker/dashboard`, {
        headers: {
          Accept: 'application/json',
          Authorization: `Bearer ${data.token}`,
        },
      });
      const dashboardData = await dashboardResponse.json();

      if (!dashboardResponse.ok) {
        throw new Error(dashboardData.message || 'Unable to load dashboard.');
      }

      setDashboard(dashboardData);
      setScreen('dashboard');
    } catch (error) {
      Alert.alert('Login failed', error.message);
    } finally {
      setLoading(false);
    }
  };

  const handleLogout = async () => {
    if (token) {
      await request('/mobile/logout', { method: 'POST' }).catch(() => null);
    }

    setToken(null);
    setDashboard(null);
    setScreen('login');
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar style="dark" />
      {screen === 'login' ? (
        <LoginScreen
          login={login}
          password={password}
          loading={loading}
          onLoginChange={setLogin}
          onPasswordChange={setPassword}
          onSubmit={handleLogin}
        />
      ) : (
        <DashboardScreen dashboard={dashboard} onLogout={handleLogout} />
      )}
    </SafeAreaView>
  );
}

function LoginScreen({ login, password, loading, onLoginChange, onPasswordChange, onSubmit }) {
  return (
    <View style={styles.loginScreen}>
      <View style={styles.brandBlock}>
        <Text style={styles.appName}>Azucartrack</Text>
        <Text style={styles.title}>Farm Worker Login</Text>
        <Text style={styles.subtitle}>Sign in with the worker account from your Laravel users table.</Text>
      </View>

      <View style={styles.formCard}>
        <Text style={styles.label}>Username / Phone Number</Text>
        <TextInput
          autoCapitalize="none"
          autoCorrect={false}
          onChangeText={onLoginChange}
          placeholder="worker or 09987654321"
          style={styles.input}
          value={login}
        />

        <Text style={styles.label}>Password</Text>
        <TextInput
          onChangeText={onPasswordChange}
          placeholder="worker123"
          secureTextEntry
          style={styles.input}
          value={password}
        />

        <Pressable disabled={loading} onPress={onSubmit} style={({ pressed }) => [
          styles.primaryButton,
          pressed && styles.pressed,
          loading && styles.disabledButton,
        ]}>
          {loading ? <ActivityIndicator color="#ffffff" /> : <Text style={styles.primaryButtonText}>Login</Text>}
        </Pressable>
      </View>
    </View>
  );
}

function DashboardScreen({ dashboard, onLogout }) {
  const user = dashboard?.user || {};

  return (
    <ScrollView contentContainerStyle={styles.dashboardScreen}>
      <View style={styles.dashboardHeader}>
        <View>
          <Text style={styles.kicker}>Farm Worker Dashboard</Text>
          <Text style={styles.dashboardTitle}>Hi, {user.full_name}</Text>
          <Text style={styles.dashboardSubtitle}>{user.contact_number}</Text>
        </View>

        <Pressable onPress={onLogout} style={styles.logoutButton}>
          <Text style={styles.logoutButtonText}>Logout</Text>
        </Pressable>
      </View>
    </ScrollView>
  );
}

const styles = StyleSheet.create({
  safeArea: {
    flex: 1,
    backgroundColor: '#eef3ef',
  },
  loginScreen: {
    flex: 1,
    justifyContent: 'center',
    padding: 22,
  },
  brandBlock: {
    marginBottom: 28,
  },
  appName: {
    color: '#2f7a52',
    fontSize: 18,
    fontWeight: '800',
    marginBottom: 8,
  },
  title: {
    color: '#1f2a3d',
    fontSize: 34,
    fontWeight: '800',
  },
  subtitle: {
    color: '#5d6b7c',
    fontSize: 16,
    lineHeight: 22,
    marginTop: 8,
  },
  formCard: {
    backgroundColor: '#ffffff',
    borderColor: '#d8e1dc',
    borderRadius: 12,
    borderWidth: 1,
    padding: 18,
    shadowColor: '#243047',
    shadowOpacity: 0.08,
    shadowRadius: 18,
    elevation: 3,
  },
  label: {
    color: '#334155',
    fontSize: 14,
    fontWeight: '800',
    marginBottom: 8,
  },
  input: {
    backgroundColor: '#f8faf9',
    borderColor: '#cdd8d2',
    borderRadius: 10,
    borderWidth: 1,
    color: '#243047',
    fontSize: 16,
    marginBottom: 16,
    minHeight: 50,
    paddingHorizontal: 14,
  },
  primaryButton: {
    alignItems: 'center',
    backgroundColor: '#2f7a52',
    borderRadius: 999,
    justifyContent: 'center',
    marginTop: 4,
    minHeight: 52,
  },
  disabledButton: {
    opacity: 0.72,
  },
  pressed: {
    transform: [{ scale: 0.99 }],
  },
  primaryButtonText: {
    color: '#ffffff',
    fontSize: 16,
    fontWeight: '800',
  },
  dashboardScreen: {
    padding: 18,
    paddingBottom: 34,
  },
  dashboardHeader: {
    alignItems: 'flex-start',
    flexDirection: 'row',
    justifyContent: 'space-between',
    marginBottom: 20,
  },
  kicker: {
    color: '#557066',
    fontSize: 12,
    fontWeight: '800',
    letterSpacing: 0,
    marginBottom: 5,
    textTransform: 'uppercase',
  },
  dashboardTitle: {
    color: '#1f2a3d',
    fontSize: 28,
    fontWeight: '800',
  },
  dashboardSubtitle: {
    color: '#657488',
    fontSize: 15,
    marginTop: 4,
  },
  logoutButton: {
    backgroundColor: '#ffffff',
    borderColor: '#c8d8cf',
    borderRadius: 8,
    borderWidth: 1,
    paddingHorizontal: 12,
    paddingVertical: 10,
  },
  logoutButtonText: {
    color: '#2f6048',
    fontWeight: '800',
  },
});
