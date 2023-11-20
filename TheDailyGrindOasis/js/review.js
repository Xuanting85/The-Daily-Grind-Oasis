import { firebaseApp } from './firebase-config.js';
import { getDatabase, ref, push, serverTimestamp, onValue } from 'https://www.gstatic.com/firebasejs/10.6.0/firebase-database.js';

function isFormValid() {
    // Add validation logic here
    var email = document.getElementById('reviewForm').elements['email'].value;
    var rating = document.getElementById('reviewForm').elements['rating'].value;
    var review = document.getElementById('reviewForm').elements['review'].value;

    var emailRegex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;

    // Check if all required fields are filled and email is valid
    return email.trim() !== '' && emailRegex.test(email) && rating.trim() !== '' && review.trim() !== '';
}

function submitReview() {
    // Check if the form is valid before proceeding
    if (!isFormValid()) {
        //console.log('Please fill in all required fields.');
        return;
    }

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
    push(ref(database, 'reviews/' + product_id), newReview)
            .then(() => {
                //console.log('Review added successfully!');
                // Clear form fields after form submission
                document.getElementById('reviewForm').reset();
            })
            .catch(error => {
                //console.error('Error adding review: ', error);
            });
}

function displayReviews(product_id) {
    var database = getDatabase(firebaseApp);
    var reviewsRef = ref(database, 'reviews/' + product_id);

    // Listen for changes to the reviews node
    onValue(reviewsRef, (snapshot) => {
        // Clear existing reviews
        document.getElementById('reviewsSection').innerHTML = '';

        // Get reviews as an array
        var reviewsArray = [];
        snapshot.forEach((childSnapshot) => {
            reviewsArray.push(childSnapshot.val());
        });

        // Reverse the order of the array to display the latest review first
        reviewsArray.reverse();

        // Loop through the reviews and append them to the reviewsSection
        reviewsArray.forEach((reviewData) => {
            var reviewElement = document.createElement('div');
            reviewElement.classList.add('review-item');

            // Convert numerical rating to star icons
            var stars = Array.from({length: reviewData.rating}, (_, index) => {
                return '<i class="fas fa-star" style="color: #dcd48c;"></i>';
            }).join('');

            reviewElement.innerHTML = `
                <hr>
                <p><strong>Rating:</strong> ${stars}</p>
                <p><strong>Review:</strong> ${reviewData.review}</p>
            `;
            document.getElementById('reviewsSection').appendChild(reviewElement);
        });
    });
}

// Add an event listener to call displayReviews when the DOM is ready
document.addEventListener('DOMContentLoaded', function () {
    var submitButton = document.getElementById('submitReviewButton');
    if (submitButton) {
        submitButton.addEventListener('click', function () {
            // Check form validation before calling submitReview
            if (isFormValid()) {
                submitReview();
            } else {
                //console.log('Please fill in all required fields.');
            }
        });
    }

    // Check if the product_id is set in the URL
    var urlParams = new URLSearchParams(window.location.search);
    var product_id = urlParams.get('product_id');
    if (product_id) {
        displayReviews(product_id);
    }
});
