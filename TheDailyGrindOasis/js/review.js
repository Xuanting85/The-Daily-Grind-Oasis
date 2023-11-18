/* global firebase */

const firebaseConfig = {
    apiKey: "AIzaSyCVlVf8tzYKlboOwtAlCOMRzu3_XcjBJVY",
    authDomain: "inf2003-project-403116.firebaseapp.com",
    databaseURL: "https://inf2003-project-403116-default-rtdb.firebaseio.com",
    projectId: "inf2003-project-403116",
    storageBucket: "inf2003-project-403116.appspot.com",
    messagingSenderId: "168278687060",
    appId: "1:168278687060:web:331ef7b8893d20a93fdcc1",
};

// Initialize firebase
firebase.initializeApp(firebaseConfig);

// Reference database named "reviews"
var reviewsDB = firebase.database().ref("reviews");

document.getElementById("reviewForm").addEventListener("submit", submitForm);

function submitForm(e) {
    e.preventDefault();

    var email = getElementVal("email");
    var rating = getElementVal("rating");
    var comment = getElementVal("comment");

    saveMessages(email, rating, comment);

    // Clear form
    document.getElementById("reviewForm").reset();
}

const saveMessages = (email, rating, comment) => {
    var newContactForm = reviewsDB.push();

    newContactForm.set({
        email: email,
        rating: rating,
        comment: comment,
    });
};

const getElementVal = (id) => {
    return document.getElementById(id).value;
};