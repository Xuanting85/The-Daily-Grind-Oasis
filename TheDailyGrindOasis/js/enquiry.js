import { firebaseApp, firestore } from './firebase-config.js';
import { collection, addDoc, serverTimestamp } from 'https://www.gstatic.com/firebasejs/10.6.0/firebase-firestore.js';

document.addEventListener('DOMContentLoaded', function () {
    var enquiryForm = document.getElementById('enquiryForm');

    if (enquiryForm) {
        enquiryForm.addEventListener('submit', function (event) {
            event.preventDefault();
            submitEnquiry();
        });
    }

    function submitEnquiry() {
        var fullName = document.getElementById('fullName').value;
        var email = document.getElementById('email').value;
        var category = document.getElementById('category').value;
        var question = document.getElementById('question').value;

        // Get a reference to the firestore service
        var database = firestore;

        // Create a new enquiry object with serverTimestamp
        var newEnquiry = {
            fullName: fullName,
            email: email,
            category: category,
            question: question,
            timestamp: serverTimestamp() // Use serverTimestamp here
        };

        // Add the enquiry to the 'enquiries' collection
        addDoc(collection(database, 'enquiries'), newEnquiry)
                .then(() => {
                    // Enquiry added successfully, you can perform further actions
                    console.log('Enquiry added successfully!');
                    // Clear form fields after submission
                    enquiryForm.reset();
                })
                .catch(error => {
                    // Handle error
                    console.error('Error adding enquiry: ', error);
                });
    }
});
