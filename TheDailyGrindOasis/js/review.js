import { firebaseApp } from './firebase-config.js';
import { getDatabase, ref, push, serverTimestamp } from 'https://www.gstatic.com/firebasejs/10.6.0/firebase-database.js';

console.log("review.js loaded");
console.log(firebaseApp);

function submitReview() {
    var product_id = document.getElementById('reviewForm').elements['product_id'].value;
    var email = document.getElementById('reviewForm').elements['email'].value;
    var rating = document.getElementById('reviewForm').elements['rating'].value;
    var review = document.getElementById('reviewForm').elements['review'].value;

    // Get a reference to the database service
    var database = getDatabase(firebaseApp);

    // Create a new review object with serverTimestamp
    var newReview = {
        email: email,
        rating: rating,
        review: review,
        timestamp: serverTimestamp()
    };

    // Push the review to the database under the product_id node
    push(ref(database, 'reviews/' + product_id), newReview, function (error) {
        if (error) {
            console.error('Error adding review: ', error);
        } else {
            console.log('Review added successfully!');
            // You can add additional logic here, such as displaying a success message or redirecting the user.
        }
    });
}

// Add an event listener to call submitReview when the DOM is ready
document.addEventListener('DOMContentLoaded', function () {
    var submitButton = document.getElementById('submitReviewButton');
    if (submitButton) {
        submitButton.addEventListener('click', submitReview);
    }
});
