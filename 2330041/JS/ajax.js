function searchOrders() {
    // Get the value from the search input
    var searchOrder = document.getElementById("searchOrder").value;

    // Hide the form to avoid duplication while loading results
    document.getElementById('searchForm').style.display = 'none';

    // Create a new XMLHttpRequest object
    let xhr = new XMLHttpRequest();

    // Define the POST request to the PHP handler
    xhr.open('POST', 'Objects/orders_handler.php');

    // Set the request header
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    // Define what happens when the request state changes
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            // Get the response from the server
            let response = xhr.responseText;

            // Check if the response contains error message or order results
            if (response.includes("No orders")) {
                // If no orders found, show the error message in the form
                document.getElementById('searchResults').innerHTML = '<p class="redtext errorresult">' + response + '</p>';
            } else {
                // Otherwise, display the results in the searchResults div
                document.getElementById("searchResults").innerHTML = response;
            }
        }
    };

    // Send the request with the search term
    xhr.send("SearchedOrderField=" + encodeURIComponent(searchOrder));
}



function deleteOrder(oid) {
    let xhr = new XMLHttpRequest();
    
    // Define the request
    xhr.open('POST', 'Objects/orders_handler.php');
    
    // Set the request headers
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    // Handle the response
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            
            // Optionally refresh the search results
            searchOrders();
        }
    };
    
  xhr.send("O_id=" + encodeURIComponent(oid));
}

