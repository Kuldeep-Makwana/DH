const products = Array.from(document.querySelectorAll('.product'));
    const productList = document.getElementById('product-list');

    function filterAndSort() {
      const priceFilter = document.getElementById('price').value;
      const ratingFilter = document.getElementById('rating').value;
      const sortOption = document.getElementById('sort').value;

      let filtered = products.filter(p => {
        const price = parseInt(p.dataset.price);
        const rating = parseInt(p.dataset.rating);

        // Price filter
        if (priceFilter === "500" && price >= 500) return false;
        if (priceFilter === "500-1000" && (price < 500 || price > 1000)) return false;
        if (priceFilter === "1000" && price < 1000) return false;

        // Rating filter
        if (ratingFilter !== "all" && rating < parseInt(ratingFilter)) return false;

        return true;
      });

      // Sorting
      if (sortOption === "low-high") {
        filtered.sort((a,b) => a.dataset.price - b.dataset.price);
      } else if (sortOption === "high-low") {
        filtered.sort((a,b) => b.dataset.price - a.dataset.price);
      } else if (sortOption === "newest") {
        filtered.reverse(); // just demo, ideally add "date" attribute
      }

      // Update DOM
      productList.innerHTML = "";
      filtered.forEach(p => productList.appendChild(p));
    }

    document.getElementById('price').addEventListener('change', filterAndSort);
    document.getElementById('rating').addEventListener('change', filterAndSort);
    document.getElementById('sort').addEventListener('change', filterAndSort);