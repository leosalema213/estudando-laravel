<!DOCTYPE html>
<html lang="en">

<head>
    @include('home.head')
</head>

<body>
    @include('home.nav')
    <div class="max-w-7xl mx-auto ">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nome</th>
                    <th>Tipo</th>
                    <th>Quantidade</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>

            </tbody>
        </table>
    </div>



    @include('home.footerjs')

</body>

<script src="{{asset('assets/js/gestao_alimentos.js')}}" defer>

</script>

</html>