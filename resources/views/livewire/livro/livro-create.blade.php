<div class="container d-flex justify-content-center align-items-center ">
    
        <section class="mb-2">
            <div class="card text-center">
                <div class="card shadow-lg p-2" style="width: 500px; border: radius 60px;">
                    <div class="card-body p-3 mb-2 bg-warning-subtle text-warning-emphasis">
                        <form wire:submit.prevent="store">
                        <h3 class="text-primary-emphasis">Cadastrar livros</h3>
                        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
                            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
                            crossorigin="anonymous"></script>

                        <div class="mb-3 text-start">
                            <label for="formGroupExampleInput" class="form-label">Título</label>
                            <input type="text" class="form-control" id="formGroupExampleInput"
                                placeholder="">
                        </div>

                        <div class="mb-3 text-start">
                            <label for="formGroupExampleInput2" class="form-label">Gênero</label>
                            <input type="text" class="form-control" id="formGroupExampleInput2" placeholder="">
                        </div>

                        <div class="mb-3 text-start">
                            <label for="formGroupExampleInput" class="form-label">Autor</label>
                            <input type="text" class="form-control" id="formGroupExampleInput" placeholder="">
                        </div>

                        <div class="mb-3 text-start">
                            <label for="formGroupExampleInput2" class="form-label">Ano de publicação do livro</label>
                            <input type="text" class="form-control" id="formGroupExampleInput2" placeholder="">
                        </div>

                        <button type="submit" class="btn btn-primary input-group mb-3">Salvar livro</button>
                    </div>
                </div>
            </div>
        </section>
    </div>
