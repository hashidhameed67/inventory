<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product List</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f8f9fa;
      margin: 0;
      padding: 20px;
    }
    h1 {
      text-align: center;
      color: #333;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
      margin-top: 20px;
    }
    th, td {
      padding: 12px;
      border: 1px solid #ddd;
      text-align: left;
    }
    th {
      background-color: #007bff;
      color: white;
    }
  </style>
</head>
<body>
  <h1>Product List</h1>

  <table id="productTable">
    <thead>
      <tr>
        <th>ID</th>
        <th>SKU</th>
        <th>Name</th>
        <th>Description</th>
        <th>Base Price</th>
        <th>Dynamic Price</th>
        <th>Total Quantity</th>
      </tr>
    </thead>
    <tbody>
      <tr><td colspan="7" style="text-align:center;">Loading...</td></tr>
    </tbody>
  </table>

 <script>
  fetch('http://127.0.0.1:8000/api/products')
    .then(response => response.json())
    .then(result => {
      const tbody = document.querySelector("#productTable tbody");
      tbody.innerHTML = "";


      let products = [];

      if (Array.isArray(result.data)) {
        products = result.data; 
      } else if (result.data && result.data.data) {
        products = result.data.data;
      } else {
        console.error("Unexpected data format:", result);
        tbody.innerHTML =
          `<tr><td colspan="7" style="text-align:center;color:red;">Unexpected response format</td></tr>`;
        return;
      }

      if (products.length === 0) {
        tbody.innerHTML = `<tr><td colspan="7" style="text-align:center;">No products found</td></tr>`;
        return;
      }

      products.forEach(product => {
        const row = `
          <tr>
            <td>${product.id}</td>
            <td>${product.sku}</td>
            <td>${product.name}</td>
            <td>${product.description || '-'}</td>
            <td>${product.base_price}</td>
            <td>${product.dynamic_price}</td>
            <td>${product.total_quantity}</td>
          </tr>
        `;
        tbody.insertAdjacentHTML("beforeend", row);
      });
    })
    .catch(err => {
      document.querySelector("#productTable tbody").innerHTML =
        `<tr><td colspan="7" style="color:red;text-align:center;">Error loading products: ${err}</td></tr>`;
    });
</script>

</body>
</html>
