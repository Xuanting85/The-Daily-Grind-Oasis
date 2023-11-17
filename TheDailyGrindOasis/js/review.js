const firebaseConfig = {
    apiKey: "AIzaSyCVlVf8tzYKlboOwtAlCOMRzu3_XcjBJVY",
    authDomain: "inf2003-project-403116.firebaseapp.com",
    databaseURL: "https://inf2003-project-403116-default-rtdb.firebaseio.com",
    projectId: "inf2003-project-403116",
    storageBucket: "inf2003-project-403116.appspot.com",
    messagingSenderId: "168278687060",
    appId: "1:168278687060:web:331ef7b8893d20a93fdcc1",
};

// Initialize Firebase
firebase.initializeApp(firebaseConfig);

// Create Reference to Database (reviews)
var reviewFormDB = firebase.database().ref("reviewForm");

document.getElementById("reviewForm").addEventListener("submit", submitForm);

function submitForm(e) {
    e.preventDefault();

    var email = getElementVal("email");
    var rating = getElementVal("rating");
    var review = getElementVal("review");

    // saveMessage(email, rating, review);

    console.log(email, rating, review);
}

const saveMessage = (email, rating, review) => {
    var newReviewForm = reviewFormDB.push();

    newReviewForm.set({
        email: email,
        rating: rating,
        review: review
    });
}

const getElementVal = (id) => {
    return document.getElementById(id).value;
};