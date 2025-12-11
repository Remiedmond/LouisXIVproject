
    <link rel="stylesheet" href="/css/navetfooter.css">

<style>
    footer{
        display: flex;
        flex-direction: row;
        justify-content: space-evenly;
        align-items: center;
        align-content: center;
        background:
        linear-gradient(rgba(218, 165, 32, 0.0), rgba(218, 165, 32, 0.99)),
        url("https://www.transparenttextures.com/patterns/black-scales.png");


    }
    footer img{
        max-width: 200px;
    }
    .armoirerie{
        margin-top: 2rem;
        margin-bottom: 2rem;
    }
    .font-lt-perfume {
            font-family: 'LT Perfume', sans-serif;
            color: #fff;
        }
        .font-lt-perfume:hover{
            font-family: 'LT Perfume', sans-serif;
            color: #e0cccc;
        }
        .font-lt-perfume a{
            text-decoration: none;
        }

        @media screen and (max-width: 1023px) {
            .navbar-menu {
                background-color: #da3c20;
                box-shadow: 0 8px 16px rgba(10, 10, 10, .1);
                padding: .5rem 0;
            }
            footer{
                display: flex;
                flex-direction: column;
            }
            footer img{
                max-width: 150px;
            }
        }
</style>

<footer>
    <img class="armoirerie" src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/bc/Grand_Royal_Coat_of_Arms_of_France_%26_Navarre.svg/langfr-960px-Grand_Royal_Coat_of_Arms_of_France_%26_Navarre.svg.png" alt="armoirerie du roi">
    <div class="content has-text-centered">
        <img src="/img/Couronne fond blanc.png" alt="Couronne">
        <p class="font-lt-perfume has-text-weight-bold is-size-2" >
            Le Royaume des Courtisans.
        </p>
    </div>
</footer>
