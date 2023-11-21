import { firebaseApp, firestore } from './firebase-config.js';
import { collection, addDoc, serverTimestamp, getDocs, query, where, orderBy } from 'https://www.gstatic.com/firebasejs/10.6.0/firebase-firestore.js';

document.addEventListener('DOMContentLoaded', function () {
    var reviewForm = document.getElementById('reviewForm');
    var reviewsSection = document.getElementById('reviewsSection');

    // Function to retrieve and display reviews based on product ID
    async function displayReviewsByProductId(product_id) {
        // Clear existing content in reviewsSection
        reviewsSection.innerHTML = '';

        // Get a reference to the firestore service
        var database = firestore;

        // Create a query to get reviews for a specific product, ordered by timestamp
        var reviewsQuery = query(
                collection(database, 'reviews'),
                where('product_id', '==', product_id),
                orderBy('timestamp', 'desc')
                );

        // Get the reviews
        var reviewsSnapshot = await getDocs(reviewsQuery);

        // Loop through the reviews and append to reviewsSection
        reviewsSnapshot.forEach(doc => {
            var reviewData = doc.data();
            var reviewElement = document.createElement('div');

            // Convert numeric rating to star icons
            var ratingStars = '';
            for (let i = 0; i < reviewData.rating; i++) {
                ratingStars += '<i class="fas fa-star" style="color: #dcd48c;"></i>';
            }

            reviewElement.innerHTML = `
                <div class="review-item">
                    <p class="rating"><strong>Rating:</strong> ${ratingStars}</p>
                    <p class="comment"><strong>Review:</strong> ${reviewData.review}</p>
                </div>
                <hr>
            `;
            reviewsSection.appendChild(reviewElement);
        });
    }

    // Initial display of reviews (you may need to get the product_id dynamically)
    // Example: displayReviewsByProductId('your_product_id');

    // Check if product_id is available in the URL (you might need to adjust this based on your URL structure)
    var product_id = window.location.search.split('product_id=')[1];

    if (product_id) {
        displayReviewsByProductId(product_id);
    }

    if (reviewForm) {
        reviewForm.addEventListener('submit', async function (event) {
            event.preventDefault();

            try {
                // Submit review
                await submitReview();

                // Display reviews after submission
                displayReviewsByProductId(product_id);
            } catch (error) {
                console.error('Error submitting review:', error);
            }
        });
    }

    async function submitReview() {
        var product_id = document.getElementById('reviewForm').elements['product_id'].value;
        var email = document.getElementById('reviewForm').elements['email'].value;
        var rating = document.getElementById('reviewForm').elements['rating'].value;
        var review = document.getElementById('reviewForm').elements['content'].value;

        // Get a reference to the firestore service
        var database = firestore;

        // Create a new review object with serverTimestamp
        var newReview = {
            product_id: product_id,
            email: email,
            rating: rating,
            review: review,
            timestamp: serverTimestamp()
        };

        // Add the review to the 'reviews' collection
        await addDoc(collection(database, 'reviews'), newReview);

        // Alert to user on form submission
        window.alert('Review submitted successfully!');

        // Clear form fields after submission
        reviewForm.reset();
    }
});
