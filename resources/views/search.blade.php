<input id="search">

<button onclick="search()">Search</button>

<div id="products"></div>

<script>
function search(){

let q=document.getElementById("search").value;

fetch(`/api/products?q=${q}`)
.then(res=>res.json())
.then(data=>{

let html="";

data.data.forEach(p=>{
html+=`<div>
<a href="/product/${p.id}">
${p.name} - $${p.price}
</a>
</div>`;
});

document.getElementById("products").innerHTML=html;

});
}
</script>