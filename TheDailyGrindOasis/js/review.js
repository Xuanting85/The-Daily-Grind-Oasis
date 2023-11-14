import { initializeApp } from 'firebase/app'
import {
    getFirestore, collection, getDocs
} from 'firebase/firestore'

// Web app's Firebase configuration
const firebaseConfig = {
    apiKey: "AIzaSyCVlVf8tzYKlboOwtAlCOMRzu3_XcjBJVY",
    authDomain: "inf2003-project-403116.firebaseapp.com",
    projectId: "inf2003-project-403116",
    storageBucket: "inf2003-project-403116.appspot.com",
    messagingSenderId: "168278687060",
    appId: "1:168278687060:web:a3bbe0bab3d367013fdcc1",
};

// Initialize Firebase
initializeApp(firebaseConfig);

// Initialize services
const db = getFirestore()

// Collection Reference
const colRef = collection(db, 'reviews')

// Get collection data
getDocs(colRef)
.thenn((snapshot) => {
    console.log(snapshot.docs)
})