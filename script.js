 

    document.getElementById("searchButton").addEventListener("click", async () => {
        const query = document.getElementById("searchInput").value.trim();
        if (!query) {
            alert("Please enter a product name to search.");
            return;
        }
    
        const resultsContainer = document.getElementById("productResults");
        resultsContainer.style.display = "block";
        
        const loadingElement = document.getElementById("loading");
        if (loadingElement) {
            loadingElement.classList.remove("hidden");
        }
        
        const apiKey = "AIzaSyAIypMrsGuFY04FRbpi3sg1830ey_pV7tk"; // Replace with your API Key
        const searchEngineId = "32837dbe379ee47f1";
    
        try {
            const response = await fetch(
                `https://www.googleapis.com/customsearch/v1?q=${encodeURIComponent(query)}+
                site:amazon.com+OR+site:flipkart.com+OR+site:jiomart.com+OR+site:tatadigital.com+OR+
                site:myntra.com+OR+site:croma.com+OR+site:reliancedigital.in&key=${apiKey}&cx=${searchEngineId}`
            );
    
            const data = await response.json();
            const products = filterRelevantResults(data.items || [], query);
            displayResults(products);
        } catch (error) {
            console.error("Error fetching data:", error);
            resultsContainer.innerHTML = '<p>Error fetching data. Try again.</p>';
        } finally {
            if (loadingElement) {
                loadingElement.classList.add("hidden");
            }
            
        }
    });
    
    function filterRelevantResults(items, query) {
        return items.map(item => ({
            name: item.title,
            link: item.link,
            image: item.pagemap?.cse_image?.[0]?.src || 'placeholder.jpg',
            description: item.snippet
        }));
    }
    
    function displayResults(products) {
        const amazonContainer = document.querySelector("#amazonResults .results-container");
        const flipkartContainer = document.querySelector("#flipkartResults .results-container");
        const jiomartContainer = document.querySelector("#jiomartResults .results-container");
        const tataneuContainer = document.querySelector("#tataneuResults .results-container");
        const myntraContainer = document.querySelector("#myntraResults .results-container");
        const cromaContainer = document.querySelector("#cromaResults .results-container");
        const relianceContainer = document.querySelector("#relianceResults .results-container");

    
        amazonContainer.innerHTML = "";
        flipkartContainer.innerHTML = "";
        jiomartContainer.innerHTML = "";
        tataneuContainer.innerHTML = "";
        myntraContainer.innerHTML = "";
        cromaContainer.innerHTML = "";
        relianceContainer.innerHTML = "";
    
        if (products.length === 0) {
            amazonContainer.innerHTML = "<p>No products found on Amazon.</p>";
            flipkartContainer.innerHTML = "<p>No products found on Flipkart.</p>";
            jiomartContainer.innerHTML = "<p>No products found on JioMart.</p>";
            tataneuContainer.innerHTML = "<p>No products found on Tata Neu.</p>";
            myntraContainer.innerHTML = "<p>No products found on Myntra.</p>";
            cromaContainer.innerHTML = "<p>No products found on Croma.</p>";
            relianceContainer.innerHTML = "<p>No products found on Reliance Digital.</p>";
            return;
        }
    
        products.forEach(product => {
            const productCard = `
                <div class="product-card">
                    <img src="${product.image}" alt="${product.name}" class="product-image">
                    <div class="product-details">
                        <h4 class="product-name">${product.name}</h4>
                        <p class="product-description">${product.description}</p>
                        <a href="${product.link}" target="_blank" class="buy-button">Buy Now</a>
                    </div>
                </div>
            `;
    
            if (product.link.includes("amazon")) {
                amazonContainer.innerHTML += productCard;
            } else if (product.link.includes("flipkart")) {
                flipkartContainer.innerHTML += productCard;
            } else if (product.link.includes("jiomart")) {
                jiomartContainer.innerHTML += productCard;
            } else if (product.link.includes("tatadigital")) {
                tataneuContainer.innerHTML += productCard;
            } else if (product.link.includes("myntra")) {
                myntraContainer.innerHTML += productCard;
            } else if (product.link.includes("croma")) {
                cromaContainer.innerHTML += productCard;
            } else if (product.link.includes("reliancedigital")) {
                relianceContainer.innerHTML += productCard;
            }
        });
    }
    