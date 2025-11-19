<?php require_once 'auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff DashBoard</title>
    <link rel="stylesheet" href="staff.css?v=2">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="animated-bg"></div>
    <div class="wave"></div>
    <div class="wave wave2"></div>
    <div class="wave wave3"></div>
    <div class="main-form">
        <h1 class="dashboard-title">Staff Dashboard</h1>
        <button type="button" id="recordSale-button">Record Sale <i class="fa-sharp fa-solid fa-pen"></i></button>
        <form action="staffPage.php" method="POST" id="record-sale" class="glass-form" style="display: none;">
            <div id="sale-fields"></div>
        </form>

        <button type="button" id="deleteSale-button">Delete Sale <i class="fa-sharp fa-solid fa-trash"></i></button>
        <form action="staffPage.php" method="POST" id="delete-sale" class="glass-form" style="display: none;">
            <div id="delete-fields"></div>
        </form>

        <button type="button" id="report-button">Generate Sales Report  <i class="fa-sharp fa-solid fa-chart-pie"></i></button>
        <div id="sales-report-table" class="staff-output" style="display:none;"></div>

        <button type="button" id="best-selling-btn">Show Best Selling Products <i class="fa-sharp-duotone fa-solid fa-chart-line"></i></button>
        <div id="best-selling-table" class="staff-output" style="display:none;"></div>
    </div>

<script>
    let products = [];
    fetch('getProducts.php')
    .then(response => response.json())
    .then(data => {
        products = data;
    })
    .catch(error => console.error('Error fetching products:', error));

    // Record Sale
    let saleFieldsCreated = false;
    const saleButton = document.getElementById("recordSale-button");
    const saleForm = document.getElementById("record-sale");
    saleButton.addEventListener("click", function() {
        const fields = document.getElementById("sale-fields");
        if (!saleFieldsCreated) {
            let productOptions = '<option value="">Select Product</option>';
            products.forEach(product => {
                productOptions += `<option value="${product.product_id}" data-price="${product.price}">${product.product_name} - $${product.price}</option>`;
            });

            fields.innerHTML = `
                <label for="sale-id">Enter Sale ID: </label>
                <input type="number" name="sale_id" required id="sale-id" min="1">
                <label for="staff-id">Enter Staff Number:</label>
                <input type="number" name="staff_no" required id="staff-id" min="0">
                <label for="customer-id">Enter Customer ID:</label>
                <input type="number" name="customer_id" required id="customer-id" min="1">
                <label for="product-id">Select Product:</label>
                <select name="product_id" required id="product-id">
                    ${productOptions}
                </select>
                <label for="quantity">Enter Quantity: </label>
                <input type="number" name="quantity" required id="quantity" min="1">
                <label for="Price">Enter Price: </label>
                <input type="number" name="price" required id="Price" step="0.01" min="0.01">
                <label for="total-price">Total Price: </label>
                <input type="number" name="total_price" required id="total-price" step="0.01" min="0.01">
                <label for="sale-date">Enter Date:</label>
                <input type="date" name="sale_date" required id="sale-date">
                <input type="submit" value="Submit Sale">
            `;
            saleFieldsCreated = true;
            setTimeout(() => {
                const productSelect = document.getElementById("product-id");
                const quantityInput = document.getElementById("quantity");
                const priceInput = document.getElementById("Price");
                const totalPriceInput = document.getElementById("total-price");
                function calculateTotal() {
                    const quantity = parseFloat(quantityInput.value) || 0;
                    const unitPrice = parseFloat(priceInput.value) || 0;
                    const total = quantity * unitPrice;
                    totalPriceInput.value = total.toFixed(2);
                }
                productSelect.addEventListener("change", function() {
                    const selectedOption = this.options[this.selectedIndex];
                    const price = selectedOption.getAttribute("data-price");
                    if (price) {
                        priceInput.value = parseFloat(price).toFixed(2);
                        calculateTotal();
                    }
                });
                quantityInput.addEventListener("input", calculateTotal);
            }, 0);
        }
        saleForm.style.display = 'flex';
        saleButton.style.display = 'none';
    });

    // Delete Sale
    let deleteFieldsCreated = false;
    const deleteSaleButton = document.getElementById("deleteSale-button");
    const deleteForm = document.getElementById("delete-sale");

    deleteSaleButton.addEventListener("click", function() {
        const deleteFields = document.getElementById("delete-fields");

        if (!deleteFieldsCreated) {
            deleteFields.innerHTML = `
                <label for="delete-sale-id">Enter Sale ID to Delete: </label>
                <input type="number" name="delete_sale_id" required id="delete-sale-id" min="1">
                <input type="submit" value="Delete Sale">
            `;
            deleteFieldsCreated = true;
        }

        deleteForm.style.display = 'flex';
        deleteSaleButton.style.display = 'none';
    });

    // Best Selling Products
    document.getElementById('best-selling-btn').addEventListener('click', function() {
        const tableDiv = document.getElementById('best-selling-table');
        if (tableDiv.style.display === 'none') {
            fetch('bestSellingProducts.php')
                .then(response => response.text())
                .then(html => {
                    tableDiv.innerHTML = html;
                    tableDiv.style.display = 'block';
                })
                .catch(error => {
                    tableDiv.innerHTML = '<p>Error loading best selling products.</p>';
                    tableDiv.style.display = 'block';
                });
            this.textContent = "Hide Best Selling Products";
        } else {
            tableDiv.style.display = 'none';
            this.textContent = "Show Best Selling Products";
        }
    });
    const report_button = document.getElementById("report-button")
    report_button.addEventListener("click", function (event) {
        const report_table = document.getElementById("sales-report-table")
        if (report_table.style.display === 'none') {
            fetch('salesReport.php')
            .then(res => res.text())
            .then(html => {
                report_table.innerHTML = html
                report_table.style.display = 'block'
                report_button.innerText = 'Hide Sales Report';
            })
        } else {
        report_table.style.display = 'none';
        report_button.innerText = 'Generate Sales Report';
    }
    })
</script>
</body>
</html>