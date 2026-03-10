<h1 id="name"></h1>
<p id="desc"></p>
<p id="price"></p>

<script>

let id = window.location.pathname.split("/").pop();

fetch(`/api/products/${id}`)
.then(res=>res.json())
.then(p=>{

document.getElementById("name").innerText=p.name;
document.getElementById("desc").innerText=p.description;
document.getElementById("price").innerText=p.price;

});

</script>