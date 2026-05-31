<?php include 'includes/header.php'; ?>
$sql = "
INSERT INTO newsletter(email)
VALUES('$email')
";

mysqli_query($conn,$sql);
<main>
<section class="form-section">

    <div class="form-container">

        <h2>
            Newsletter
        </h2>

        <form method="POST">

            <div class="form-group">

                <input
                    type="email"
                    name="email"
                    placeholder="Votre email"
                    required
                >

            </div>

            <button
                type="submit"
                class="form-btn"
            >
                S'inscrire
            </button>

        </form>

    </div>

</section>
</main>
<?php include 'includes/footer.php'; ?>