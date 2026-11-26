<style>
    .not-found {
        box-sizing: border-box;
        min-height: calc(100vh - 16px);
        display: grid;
        place-content: center;
        gap: 1rem;
        padding: 1.5rem;
        text-align: center;
        font-family: sans-serif;
    }

    .not-found h1,
    .not-found p {
        margin: 0;
    }

    .not-found strong {
        display: block;
        font-size: 6rem;
        line-height: 1;
        color: #a62632;
    }

    .not-found a {
        color: #174b86;
        font-weight: bold;
    }
</style>

<section class="not-found" aria-labelledby="not-found-title">
    <h1 id="not-found-title"><strong>404</strong>Page not found</h1>
    <p>This address doesn't match any page on My Cinema !</p>
    <a href="<?= BASE_URI ?>/">Return to the home page</a>
</section>