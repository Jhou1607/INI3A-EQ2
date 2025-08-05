import React from 'react';
import { useGoogleLogin } from '@react-oauth/google';
import { IonButton } from '@ionic/react';
import API from '../lib/api';

interface GoogleLoginButtonProps {
  onSuccess?: (user: any) => void;
  onError?: (error: any) => void;
  className?: string;
  children?: React.ReactNode;
}

const GoogleLoginButton: React.FC<GoogleLoginButtonProps> = ({ 
  onSuccess, 
  onError, 
  className = "btnGoogle1",
  children = "Continuar com Google"
}) => {
  const api = new API();

  const login = useGoogleLogin({
    onSuccess: async (response) => {
      try {
        // Busca os dados do usuário do Google
        const userInfoResponse = await fetch('https://www.googleapis.com/oauth2/v3/userinfo', {
          headers: {
            Authorization: `Bearer ${response.access_token}`,
          },
        });

        const userInfo = await userInfoResponse.json();

        // Envia os dados para o backend
        const backendResponse = await api.post('api/google-login', {
          google_id: userInfo.sub,
          name: userInfo.given_name,
          surname: userInfo.family_name,
          email: userInfo.email,
          profile_picture: userInfo.picture,
        });

        // Salva o token
        localStorage.setItem('token', backendResponse.access_token);

        if (onSuccess) {
          onSuccess(backendResponse.user);
        } else {
          try {
            // Verifica se é primeiro login (usuário recém criado)
            const isFirstLogin = backendResponse.is_new_user || false;
            
            console.log('Backend response:', backendResponse);
            console.log('Is new user:', isFirstLogin);
            
            if (isFirstLogin) {
              // Primeiro login - vai para configurações
              console.log('Redirecionando para configurações...');
              window.location.href = '/configuracoes/configuracoes';
            } else {
              // Usuário já existia - vai para página inicial
              console.log('Redirecionando para página inicial...');
              window.location.href = '/pagInicial/home';
            }
          } catch (error) {
            // Fallback: se algo der errado, vai para página inicial
            console.warn('Erro no redirecionamento, indo para página inicial:', error);
            window.location.href = '/pagInicial/home';
          }
          // window.location.reload(); // Removido temporariamente para debug
        }

      } catch (error) {
        console.error('Erro no login Google:', error);
        if (onError) {
          onError(error);
        }
      }
    },
    onError: (error) => {
      console.error('Erro no login Google:', error);
      if (onError) {
        onError(error);
      }
    },
  });

  return (
    <IonButton 
      className={className} 
      onClick={() => login()}
    >
      <h3 className='h33'>{children}</h3>
    </IonButton>
  );
};

export default GoogleLoginButton; 