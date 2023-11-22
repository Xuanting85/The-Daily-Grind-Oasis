function updateTotal(cartId, price) {
    const quantity = document.getElementById(`quantity${cartId}`).value;
    const total = quantity * price;
    document.getElementById(`totalPrice${cartId}`).innerText = total.toFixed(2);
}
