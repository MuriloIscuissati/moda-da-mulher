<?php require __DIR__ . "/header.php"; ?>

<main class="produto">

    <div class="container">
        <nav class="mt-5" >
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Produtos</a></li>
                <li class="breadcrumb-item active" aria-current="page">Produto</li>
            </ol>
        </nav>


        <div class="row">
            <div class="col-md-7">
                <img src="assets/images/produtos/details/foto-carrinho-camiseta-manga-comprida.jpg" class="w-100" alt="">
            </div>
            <div class="col-md-5">

                <h1>Camisa Manga Comprida</h1>

                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Nostrum delectus cumque ad tempore eius tenetur, alias, labore vel ipsam similique, illum earum iure dolore deserunt. Assumenda fugit optio earum incidunt.</p>
                <div class="rating">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                </div>


                <h5 class="preco mt-3">R$79.99</h5>

                <span>Em até 12x sem juros</span>

                <div class="comprar mt-3">
                    <form action="">

                        <select class="form-select" aria-label="Default select example">
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="3">4</option>
                            <option value="3">5</option>
                            <option value="3">6</option>
                            <option value="3">7</option>
                            <option value="3">8</option>
                            <option value="3">9</option>
                            <option value="3">10</option>
                            <option value="3">11</option>
                            <option value="3">12</option>
                        </select> 


                        <button type="submit" class="btn btn-success w-100 mt-4 mb-4">COMPRAR</button>
                        
                        
                    </form>

                    <div class="comentarios row">
                        <div class="col">

                            <div class="fb-comments" 
                                data-href="https://www.seusite.com/sua-pagina" 
                                data-width="100%" 
                                data-numposts="5">
                            </div>
                        </div>
                    </div>
                </div>
            </div>




        </div>
    </div>

</main>

<div id="fb-root"></div>
<script async defer crossorigin="anonymous" 
    src="https://connect.facebook.net/pt_BR/sdk.js#xfbml=1&version=v17.0" nonce="ABC123">
</script>

<?php require __DIR__ . "/footer.php"; ?>