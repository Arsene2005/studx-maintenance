<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #000;
        color: #fff;
    }

    footer {
        background-color: #000;
        padding: 40px 20px;
    }

    .footer-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 30px;
    }

    .footer-section {
        flex: 1 1 200px;
        min-width: 200px;
    }

    .footer-logo {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
    }

    .footer-logo img {
        height: 50px;
        margin-right: 10px;
    }

    .footer-section h4 {
        font-size: 16px;
        margin-bottom: 12px;
        text-transform: uppercase;
        font-weight: bold;
    }

    .footer-section ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-section ul li {
        margin-bottom: 8px;
    }

    .footer-section ul li a {
        color: #fff;
        text-decoration: none;
    }

    .footer-section ul li a:hover {
        text-decoration: underline;
    }

    .language-switch {
        margin-top: 15px;
        display: flex;
        align-items: center;
        font-size: 14px;
    }

    .language-switch span {
        margin-right: 5px;
    }

    .social-icons {
        margin-top: 20px;
    }

    .social-icons a {
        margin-right: 10px;
        display: inline-block;
    }

    .social-icons img {
        width: 24px;
        height: 24px;
        filter: invert(100%);
        transition: transform 0.2s;
    }

    .social-icons img:hover {
        transform: scale(1.1);
    }

    .footer-bottom {
        border-top: 1px solid #333;
        margin-top: 40px;
        padding-top: 20px;
        text-align: center;
        font-size: 12px;
        color: #aaa;
    }

    .footer-illustration {
        max-width: 150px;
        margin-top: 20px;
    }

    @media (max-width: 768px) {
        .footer-container {
            flex-direction: column;
            align-items: flex-start;
        }

        .footer-section {
            width: 100%;
        }

        .footer-bottom {
            text-align: left;
        }

        .footer-illustration {
            display: none;
        }
    }
</style>

<footer>
    <div class="footer-container">
        <div class="footer-section">
            <p>Questions ? <strong>Contactez-nous</strong></p>
            <p><a href="mailto:sav@studx.fr">sav@studx.fr</a></p>
            <div class="language-switch">
                <span>Français</span>
                <span>🌐</span>
            </div>
            <div class="social-icons">
                <a href="https://facebook.com" target="_blank"><img src="https://imgs.search.brave.com/W1l0ilqwTCHNZyhwhZigRoqgXC9oom4yobwRIgI8B3g/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly93d3cu/ZmVkZXJhdGlvbi1k/ZS1jaGFyaXRlLm9y/Zy9ldGFibGlzc2Vt/ZW50cy83LXBhaW5z/L2ltYWdlcyUyMHNl/cHQlMjBwYWlucy9m/YWNlYm9vay1sb2dv/LTM2eDM2LXN2Zy5w/bmcvaW1hZ2U" alt="Facebook"></a>
                <a href="https://instagram.com" target="_blank"><img src="https://imgs.search.brave.com/piclcg51vxir-sw52UZZ-UpZUAiB5lB4zsTt00sXozE/rs:fit:500:0:0:0/g:ce/aHR0cHM6Ly90My5m/dGNkbi5uZXQvanBn/LzA5LzU5LzM3LzAw/LzM2MF9GXzk1OTM3/MDA1Nl9pWU8xQWV4/a1VJeTFyTkRkT2JT/dXhuVzBEMlZHUFNM/eC5qcGc" alt="Instagram"></a>
                <a href="https://twitter.com" target="_blank"><img src="https://imgs.search.brave.com/lxDhj9E5cbjd2z3OFJCDtwJoJNXduC2txexBze_6MuE/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9hc3Nl/dHMuc3RpY2twbmcu/Y29tL2ltYWdlcy81/ODBiNTdmY2Q5OTk2/ZTI0YmM0M2M1MzYu/cG5n" alt="Twitter"></a>
            </div>
        </div>

        <div class="footer-section">
            <h4><u>StudX</h4></u>
            <ul>
                <li><a href="http://localhost/studx/Studx/pages/index.php">StudX</a></li>
                <li><a href="http://localhost/studx/Studx/pages/contact.php">Contact</a></li>
            </ul>
        </div>

        <div class="footer-section">
            <h4><u>Support</h4></u>
            <ul>
                <li><a href="../pages/faq.php">FAQ</a></li>
                <li><a href="http://localhost/studx/Studx/pages/account.php">Mon compte</a></li>
                <li><a href="../pages/politique.php">Politique de confidentialité</a></li>

            </ul>
        </div>

        <div class="footer-section">
            <h4><u>Politiques</h4></u>
            <ul>
                <li><a href="../pages/conditions.php">CGU</a></li>
                <li><a href="../pages/conditions.php">Confidentialité</a></li>
                <li><a href="../pages/mentions légales.php">Mentions légales</a></li>

            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <p>© 2025 StudX | Plateforme de vidéos en ligne</p>
        <p>Site entièrement créé par la société Les Profs Studio</p>
    </div>
</footer>
