/**
 * Firebase Authentication Module for MemoWindow
 * 
 * Handles Google Sign-in via Firebase and integrates with Laravel backend
 * 
 * @author Taylor Otwell <taylor@laravel.com>
 * @version 1.0.0
 */

// Firebase Configuration
const firebaseConfig = {
    apiKey: "AIzaSyAUTI2-Ab0-ZKaV0kon_60Uoa6SqJuldjk",
    authDomain: "leadlink-ai-api08.firebaseapp.com",
    projectId: "leadlink-ai-api08",
    storageBucket: "leadlink-ai-api08.firebasestorage.app",
    messagingSenderId: "365232756820",
    appId: "1:365232756820:web:55fcb722110cd5480d35c1"
};

// Initialize Firebase
import { initializeApp } from 'https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js';
import { 
    getAuth, 
    GoogleAuthProvider, 
    signInWithPopup, 
    onAuthStateChanged,
    signOut as firebaseSignOut
} from 'https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js';

const app = initializeApp(firebaseConfig);
const auth = getAuth(app);
const googleProvider = new GoogleAuthProvider();

// Configure Google provider
googleProvider.addScope('profile');
googleProvider.addScope('email');

class MemoWindowAuth {
    constructor() {
        this.currentUser = null;
        this.isInitialized = false;
        this.init();
    }

    /**
     * Initialize Firebase authentication
     */
    async init() {
        try {
            // Listen for auth state changes
            onAuthStateChanged(auth, (user) => {
                this.currentUser = user;
                this.handleAuthStateChange(user);
            });

            this.isInitialized = true;
            console.log('🔥 Firebase Auth initialized successfully');
        } catch (error) {
            console.error('❌ Firebase Auth initialization failed:', error);
        }
    }

    /**
     * Handle authentication state changes
     */
    async handleAuthStateChange(user) {
        if (user) {
            console.log('✅ User signed in:', user.email);
            
            // Check if already authenticated with Laravel session first
            const sessionStatus = await this.checkLaravelSession();
            
            if (!sessionStatus.authenticated) {
                // Only authenticate with Laravel if not already logged in
                try {
                    const idToken = await user.getIdToken();
                    await this.authenticateWithLaravel(idToken);
                } catch (error) {
                    console.error('❌ Failed to authenticate with Laravel:', error);
                }
            } else {
                console.log('✅ Already authenticated with Laravel session');
            }
        } else {
            console.log('👋 User signed out');
            this.currentUser = null;
        }

        // Update UI
        this.updateUI();
    }

    /**
     * Sign in with Google
     */
    async signInWithGoogle() {
        try {
            this.showLoading('Signing in with Google...');
            
            const result = await signInWithPopup(auth, googleProvider);
            const user = result.user;
            
            console.log('🎉 Google sign-in successful:', user.email);
            
            // Firebase auth state change will handle the rest
            return { success: true, user };
            
        } catch (error) {
            console.error('❌ Google sign-in failed:', error);
            this.showError('Failed to sign in with Google: ' + error.message);
            return { success: false, error: error.message };
        } finally {
            this.hideLoading();
        }
    }

    /**
     * Check Laravel session authentication status
     */
    async checkLaravelSession() {
        try {
            const response = await fetch('/api/auth/status', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                }
            });
            
            if (response.ok) {
                const data = await response.json();
                return data;
            }
            
            return { authenticated: false, user: null };
        } catch (error) {
            console.error('❌ Failed to check Laravel session:', error);
            return { authenticated: false, user: null };
        }
    }

    /**
     * Authenticate with Laravel backend using Firebase ID token
     */
    async authenticateWithLaravel(idToken) {
        try {
            const response = await fetch('/api/auth/firebase/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify({ id_token: idToken })
            });

            const data = await response.json();

            if (data.success) {
                console.log('✅ Laravel authentication successful');
                
                // Only redirect to dashboard if not already there
                if (window.location.pathname !== '/dashboard') {
                    window.location.href = '/dashboard';
                }
            } else {
                throw new Error(data.message || 'Authentication failed');
            }
        } catch (error) {
            console.error('❌ Laravel authentication failed:', error);
            throw error;
        }
    }

    /**
     * Sign out from both Firebase and Laravel
     */
    async signOut() {
        try {
            this.showLoading('Signing out...');
            
            // Sign out from Firebase
            await firebaseSignOut(auth);
            
            // Sign out from Laravel
            await fetch('/api/auth/firebase/logout', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                }
            });

            // Redirect to home page
            window.location.href = '/';
            
        } catch (error) {
            console.error('❌ Sign out failed:', error);
        } finally {
            this.hideLoading();
        }
    }

    /**
     * Get current user information
     */
    async getCurrentUser() {
        if (this.currentUser) {
            try {
                const idToken = await this.currentUser.getIdToken();
                
                const response = await fetch('/api/auth/firebase/me', {
                    headers: {
                        'Authorization': `Bearer ${idToken}`,
                        'Accept': 'application/json'
                    }
                });

                if (response.ok) {
                    const data = await response.json();
                    return data.user;
                }
            } catch (error) {
                console.error('❌ Failed to get current user:', error);
            }
        }
        return null;
    }

    /**
     * Update UI based on authentication state
     */
    updateUI() {
        const googleSignInBtn = document.getElementById('google-signin-btn');
        const googleSignOutBtn = document.getElementById('google-signout-btn');
        const authStatus = document.getElementById('auth-status');

        if (this.currentUser) {
            // User is signed in
            if (googleSignInBtn) googleSignInBtn.style.display = 'none';
            if (googleSignOutBtn) googleSignOutBtn.style.display = 'block';
            
            if (authStatus) {
                authStatus.innerHTML = `
                    <div class="flex items-center space-x-2 text-green-600">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Signed in as ${this.currentUser.email}</span>
                    </div>
                `;
            }
        } else {
            // User is signed out
            if (googleSignInBtn) googleSignInBtn.style.display = 'block';
            if (googleSignOutBtn) googleSignOutBtn.style.display = 'none';
            
            if (authStatus) {
                authStatus.innerHTML = `
                    <div class="flex items-center space-x-2 text-gray-500">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Not signed in</span>
                    </div>
                `;
            }
        }
    }

    /**
     * Show loading indicator
     */
    showLoading(message = 'Loading...') {
        const loadingEl = document.getElementById('loading-indicator');
        if (loadingEl) {
            loadingEl.innerHTML = `
                <div class="flex items-center justify-center space-x-2 text-blue-600">
                    <svg class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>${message}</span>
                </div>
            `;
            loadingEl.style.display = 'block';
        }
    }

    /**
     * Hide loading indicator
     */
    hideLoading() {
        const loadingEl = document.getElementById('loading-indicator');
        if (loadingEl) {
            loadingEl.style.display = 'none';
        }
    }

    /**
     * Show error message
     */
    showError(message) {
        const errorEl = document.getElementById('error-message');
        if (errorEl) {
            errorEl.innerHTML = `
                <div class="bg-red-50 border border-red-200 rounded-md p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-red-800">${message}</p>
                        </div>
                    </div>
                </div>
            `;
            errorEl.style.display = 'block';
            
            // Hide error after 5 seconds
            setTimeout(() => {
                errorEl.style.display = 'none';
            }, 5000);
        }
    }
}

// Initialize MemoWindow Auth when DOM is loaded
let memoWindowAuth;

document.addEventListener('DOMContentLoaded', () => {
    memoWindowAuth = new MemoWindowAuth();
    
    // Bind event listeners
    const googleSignInBtn = document.getElementById('google-signin-btn');
    const googleSignOutBtn = document.getElementById('google-signout-btn');
    
    if (googleSignInBtn) {
        googleSignInBtn.addEventListener('click', () => {
            memoWindowAuth.signInWithGoogle();
        });
    }
    
    if (googleSignOutBtn) {
        googleSignOutBtn.addEventListener('click', () => {
            memoWindowAuth.signOut();
        });
    }
});

// Export for global access
window.memoWindowAuth = memoWindowAuth;
