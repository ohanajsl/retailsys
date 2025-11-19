<?php require_once 'auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admin.css?v=2.1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Admin DashBoard</title>
</head>
<body>
    <div class="animated-bg"></div>
    <div class="main-content">
        <h2>Admin DashBoard</h2>
        <div class="admin-form">
            <form action="adminDash.php" method="POST" id="staff-form">
                <button type="button" id="staff-button">Authorise Staff  <i class="fa-solid fa-user-plus"></i></button>
                <div id="staff-fields" style="display: none;"></div>
            </form>
            <form action="adminDash.php" method="POST" id="removeStaff-form">
                <button type="button" id="removeStaff-button">De-authorise Staff  <i class="fa-solid fa-user-minus"></i></button>
                <div id="removeStaff-Fields" style="display: none;"></div>
            </form>

            <form action="adminDash.php" method="POST" id="supplier-form">
                <button type="button" id="supplier-button">Suppliers <i class="fa-sharp fa-solid fa-truck"></i></button>
                <div id="Supplier-Fields" style="display: none;"></div>
            </form>

            <form action="adminDash.php" method="POST" id="add-form">
                <button type="button" id="add-button">Add Product</button>
                <div id="addProduct-fields" style="display: none;"></div>
            </form>

            <form action="adminDash.php" method="POST" id="update-form" class="update-form">
                <button type="button" id="update-button">Update Product</button>
                <div id="updateProduct-fields" style="display: none;"></div>
            </form>

            <form action="adminDash.php" method="POST" id="delete-form">
                <button type="button" id="delete-button">Delete Product <i class="fa-sharp fa-solid fa-trash"></i></button>
                <div id="deleteProduct-fields" style="display: none;"></div>
            </form>
        </div>

        <!-- Table -->
        <button type="button" id="overview-btn" style="margin-bottom:1.5rem;">Show Overview</button>
        <div id="overview-table" class="admin-output" style="display:none;"></div>
    </div>
<script>
    const supplierButton = document.getElementById("supplier-button")
    const supplierFields = document.getElementById("Supplier-Fields")
    const supplierForm = document.getElementById("supplier-form")
    const staff = document.getElementById("staff-button")
    const add_productButton = document.getElementById("add-button")
    const update_productButton = document.getElementById("update-button")
    const delete_productButton = document.getElementById("delete-button")
    const removeStaffButton = document.getElementById("removeStaff-button")
    const removeStaffFields = document.getElementById("removeStaff-Fields")
    const removeStaffForm = document.getElementById("removeStaff-form")
    const staff_form = document.getElementById("staff-form")
    const add_productFields = document.getElementById("addProduct-fields")
    const update_productFields = document.getElementById("updateProduct-fields")
    const delete_productFields = document.getElementById("deleteProduct-fields")
    const staff_field = document.getElementById("staff-fields")

    const formHidden = document.getElementById("update-form")
    //formHidden.style.display = 'none'

    let staffFieldsCreated = false;

    staff.addEventListener("click", function(event) {
        event.preventDefault();
        if (!staffFieldsCreated) {
            staff_field.innerHTML = `
                <label for="staff-no">Create Staff Number: </label>
                <input type="number" required min="0" id="staff-no" name="staff_no">
                <label for="staff-id">Create Staff ID</label>
                <input type="text" required name="staff_id" id="staff-id">
                <label for="fname">Enter First Name: </label>
                <input type="text" required name="first_name" id="fname">
                <label for="lname">Enter Last Name: </label>
                <input type="text" required name="last_name" id="lname">
                <label for="phone">Enter Phone Number: </label>
                <input type="text" required name="phone" id="phone">
                <input type="submit" value="submit">
            `;
            staffFieldsCreated = true;
        }
        staff_field.style.display = 'block';
        staff.style.display = 'none';
    })

    staff_form.addEventListener("submit", function(event) {
        //staff.reset
    })

    let removeStaffFieldsCreated = false;
    removeStaffButton.addEventListener("click", function(event) {
        event.preventDefault();
        if (!removeStaffFieldsCreated) {
            removeStaffFields.innerHTML = `
                <label for="remove-staff-no">Enter Staff Number to De-authorise: </label>
                <input type="number" required min="0" id="remove-staff-no" name="remove_staff_no">
                <input type="submit" value="De-authorise">
            `;
            removeStaffFieldsCreated = true;
        }
        removeStaffFields.style.display = 'block';
        removeStaffButton.style.display = 'none';
    });

    removeStaffForm.addEventListener("submit", function(event) {
        //reset.()
    });

    let addProductFieldsCreated = false;
    add_productButton.addEventListener("click", function(event) {
        event.preventDefault();
        if (!addProductFieldsCreated) {
            add_productFields.innerHTML = `
                <h3>PRODUCT DETAILS</h3>
                <label for="product-name">Enter Product Name: </label>
                <input type="text" required name="product_name" id="product-name">
                <label for="amount">Enter Product Quantity: </label>
                <input type="number" required name="quantity" id="amount">
                <label for="product-id">Enter Product ID: </label>
                <input type="number" required name="product_id" id="product-id" min="1">
                <label for="price">Enter Price: </label>
                <input type="number" required name="price" min="1" step="0.01" id="price">
                <label for="cost_price">Enter Product Cost: </label>
                <input type="number" required name="cost_price" min="1" step="0.01" id="cost_price">
                <label for="supplier-id">Supplier ID: </label>
                <input type="number" required name="supplier_id" min="1" id="supplier-id">
                <label for="restock">what level should product be Reorder:</label>
                <input type="number" required name="reorder_level" min="1" id="restock">
                <input type="submit" value="submit">
            `;
            addProductFieldsCreated = true;
        }
        add_productFields.style.display = 'block';
        add_productButton.style.display = 'none';
    })

    const add_form = document.getElementById("add-form")
    add_form.addEventListener("submit", function(event) {
    })

    let updateProductFieldsCreated = false;
    update_productButton.addEventListener("click", function(event) {
        event.preventDefault();
        if (!updateProductFieldsCreated) {
            update_productFields.innerHTML = `
                <h3>UPDATE PRODUCT</h3>
                <label for="update-product-id">Enter Product ID to Update: </label>
                <input type="number" required name="product_id" id="update-product-id" min="1">
                <label for="update-product-name">Enter New Product Name: </label>
                <input type="text" name="product_name" id="update-product-name">
                <label for="update-price">Enter New Price: </label>
                <input type="number" name="price" min="1" step="0.01" id="update-price">
                <label for="update-cost_price">Enter New Product Cost: </label>
                <input type="number" name="cost_price" min="1" step="0.01" id="update-cost_price">
                <label for="update-supplier-id">Enter New Supplier ID: </label>
                <input type="number" name="supplier_id" min="1" id="update-supplier-id">
                <label for="update-restock">Enter New Reorder Level: </label>
                <input type="number" name="reorder_level" min="1" id="update-restock">
                <input type="submit" value="Update">
            `;
            updateProductFieldsCreated = true;
        }
        update_productFields.style.display = 'block';
        update_productButton.style.display = 'none';
        update_productButton.style.display = 'none';
    })

    const update_form = document.getElementById("update-form")
    update_form.addEventListener("submit", function(event) {
        //
    })

    let deleteProductFieldsCreated = false;
    delete_productButton.addEventListener("click", function(event) {
        event.preventDefault();
        if (!deleteProductFieldsCreated) {
            delete_productFields.innerHTML = `
                <h3>DELETE PRODUCT</h3>
                <label for="delete-product-id">Enter Product ID to Delete: </label>
                <input type="number" required name="product_id" id="delete-product-id" min="1">
                <input type="hidden" name="delete_product" value="1">
                <input type="submit" value="Delete">
            `;
            deleteProductFieldsCreated = true;
        }
        delete_productFields.style.display = 'block';
        delete_productButton.style.display = 'none';
    })

    const delete_form = document.getElementById("delete-form")
    delete_form.addEventListener("submit", function(event) {
        //
    })

    let supplierFieldsCreated = false;
    supplierButton.addEventListener("click", function(event) {
        event.preventDefault();
        if (!supplierFieldsCreated) {
            supplierFields.innerHTML = `
                <h3>SUPPLIER DETAILS</h3>
                <label for="supplier-name">Supplier Name: </label>
                <input type="text" required name="supplier_name" id="supplier-name">
                <label for="supplier-ID">Supplier ID: </label>
                <input type="number" required name="supplier_id" id="supplier-ID" min="1">
                <label for="supplier-phone">Phone Number: </label>
                <input type="text" required name="supplier_phone" id="supplier-phone">
                <label for="supplier-email">Email: </label>
                <input type="email" required name="supplier_email" id="supplier-email">
                <input type="submit" value="Submit">
            `;
            supplierFieldsCreated = true;
        }
        supplierFields.style.display = 'block';
        supplierButton.style.display = 'none';
    });

    supplierForm.addEventListener("submit", function(event) {
        // supplier.recet
    });

    document.getElementById('overview-btn').addEventListener('click', function() {
        const tableDiv = document.getElementById('overview-table');
        if (tableDiv.style.display === 'none') {
            fetch('adminOverview.php')
                .then(response => response.text())
                .then(html => {
                    tableDiv.innerHTML = html;
                    tableDiv.style.display = 'block';
                });
            this.textContent = "Hide Overview";
        } else {
            tableDiv.style.display = 'none';
            this.textContent = "Show Overview";
        }
    });
</script>
</body>
</html>