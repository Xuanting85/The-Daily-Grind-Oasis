import { initializeApp } from 'https://www.gstatic.com/firebasejs/10.6.0/firebase-app.js';
import { getFirestore } from 'https://www.gstatic.com/firebasejs/10.6.0/firebase-firestore.js';

var firebaseConfig = {
    apiKey: "REDACTED",
    authDomain: "inf2003-project-403116.firebaseapp.com",
    projectId: "inf2003-project-403116",
    storageBucket: "inf2003-project-403116.appspot.com",
    messagingSenderId: "168278687060",
    appId: "1:168278687060:web:331ef7b8893d20a93fdcc1"
};

// Initialize Firebase
const firebaseApp = initializeApp(firebaseConfig);
const firestore = getFirestore(firebaseApp);

export { firebaseApp, firestore };
