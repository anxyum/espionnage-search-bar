<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="./css/main.css">

    <title>Document</title>
</head>

<body>
    <?php
    require_once("./db.php");

    $search_bar_input = trim($_GET["search_bar"] ?? "");
    $search_bar = "%$search_bar_input%";
    $agent_toggle = $_GET["agent_toggle"] === "on" ? true : false;
    $operation_toggle = $_GET["operation_toggle"] === "on" ? true : false;
    $pays_toggle = $_GET["pays_toggle"] === "on" ? true : false;
    $service_toggle = $_GET["service_toggle"] === "on" ? true : false;
    ?>

    <form action="">
        <label>
            search
            <input type="text" name="search_bar" id="search_bar" value="<?php echo $search_bar_input; ?>">
        </label>
        <label>
            search agents
            <input type="checkbox" name="agent_toggle" id="agent_toggle" <?php echo $agent_toggle ? "checked" : ""; ?>>
        </label>
        <label>
            search operations
            <input type="checkbox" name="operation_toggle" id="operation_toggle" <?php echo $operation_toggle ? "checked" : ""; ?>>
        </label>
        <label>
            search countries
            <input type="checkbox" name="pays_toggle" id="pays_toggle" <?php echo $pays_toggle ? "checked" : ""; ?>>
        </label>
        <label>
            search services
            <input type="checkbox" name="service_toggle" id="service_toggle" <?php echo $service_toggle ? "checked" : ""; ?>>
        </label>

        <input type="submit" name="submit" id="submit">
    </form>

    <?php
    if ($agent_toggle) {
        echo "
        <h2>Agents</h2>
        <table>
        <thead>
            <tr>
                <th scope=\"col\">id</th>
                <th scope=\"col\">nom de code</th>
                <th scope=\"col\">nom réel</th>
                <th scope=\"col\">prénom réel</th>
                <th scope=\"col\">date de naissance</th>
                <th scope=\"col\">grade</th>
                <th scope=\"col\">spécialité</th>
                <th scope=\"col\">couverture</th>
                <th scope=\"col\">niveau d'accés</th>
                <th scope=\"col\">pays d'origine</th>
                <th scope=\"col\">service</th>
            </tr>
        </thead>
        <tbody>";

        $request = $pdo->prepare(
            "SELECT
                        a.id_agent, a.nom_code, a.nom_reel, a.prenom_reel,
                        a.date_naissance, a.grade, a.specialite, a.couverture,
                        a.niveau_acces, p.nom AS nom_pays, s.nom AS nom_service
                    FROM agent a
                    JOIN pays p
                    ON p.id_pays = a.nationalite_id
                    JOIN service s
                    ON s.id_service = a.service_id
                    WHERE a.id_agent LIKE :search
                    OR a.nom_code LIKE :search
                    OR a.nom_reel LIKE :search
                    OR a.prenom_reel LIKE :search
                    OR a.date_naissance LIKE :search
                    OR a.grade LIKE :search
                    OR a.specialite LIKE :search
                    OR a.couverture LIKE :search
                    OR a.niveau_acces LIKE :search
                    OR p.nom LIKE :search
                    OR s.nom LIKE :search"
        );
        $request->bindValue(":search", "%$search_bar%");
        $request->execute();

        while ($agent = $request->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>" .
                "<td>" . $agent["id_agent"] . "</td>" .
                "<td>" . $agent["nom_code"] . "</td>" .
                "<td>" . $agent["nom_reel"] . "</td>" .
                "<td>" . $agent["prenom_reel"] . "</td>" .
                "<td>" . $agent["date_naissance"] . "</td>" .
                "<td>" . $agent["grade"] . "</td>" .
                "<td>" . $agent["specialite"] . "</td>" .
                "<td>" . $agent["couverture"] . "</td>" .
                "<td>" . $agent["niveau_acces"] . "</td>" .
                "<td>" . $agent["nom_pays"] . "</td>" .
                "<td>" . $agent["nom_service"] . "</td>" .
                "</tr>";
        }
        echo "</tbody></table>";
    }
    ?>

    <?php
    if ($operation_toggle) {
        echo "
        <h2>Opérations</h2>
        <table>
        <thead>
            <tr>
                <th scope=\"col\">id</th>
                <th scope=\"col\">nom de code</th>
                <th scope=\"col\">description</th>
                <th scope=\"col\">date de début</th>
                <th scope=\"col\">date de fin</th>
                <th scope=\"col\">statut</th>
                <th scope=\"col\">résultat</th>
                <th scope=\"col\">pays cible</th>
                <th scope=\"col\">responsable</th>
            </tr>
        </thead>
        <tbody>";

        $request = $pdo->prepare(
            "SELECT
                        o.id_operation, o.nom_de_code, o.description,
                        o.date_debut, o.date_fin, o.statut, o.resultat,
                        p.nom AS nom_pays_cible, a.nom_code AS nom_responsable
                    FROM operation o
                    JOIN pays p
                    ON p.id_pays = o.pays_cible_id
                    JOIN agent a
                    ON a.id_agent = o.responsable_id
                    WHERE o.id_operation LIKE :search
                    OR o.nom_de_code LIKE :search
                    OR o.description LIKE :search
                    OR o.date_debut LIKE :search
                    OR o.date_fin LIKE :search
                    OR o.statut LIKE :search
                    OR o.resultat LIKE :search
                    OR p.nom LIKE :search
                    OR a.nom_code LIKE :search"
        );
        $request->bindValue(":search", "%$search_bar%");
        $request->execute();

        while ($agent = $request->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>" .
                "<td>" . $agent["id_operation"] . "</td>" .
                "<td>" . $agent["nom_de_code"] . "</td>" .
                "<td>" . $agent["description"] . "</td>" .
                "<td>" . $agent["date_debut"] . "</td>" .
                "<td>" . $agent["date_fin"] . "</td>" .
                "<td>" . $agent["statut"] . "</td>" .
                "<td>" . $agent["resultat"] . "</td>" .
                "<td>" . $agent["nom_pays_cible"] . "</td>" .
                "<td>" . $agent["nom_responsable"] . "</td>" .
                "</tr>";
        }
        echo "</tbody></table>";
    }
    ?>

    <?php
    if ($pays_toggle) {
        echo "
        <h2>Pays</h2>
        <table>
        <thead>
            <tr>
                <th scope=\"col\">id</th>
                <th scope=\"col\">nom</th>
                <th scope=\"col\">code ISO</th>
                <th scope=\"col\">continent</th>
                <th scope=\"col\">alliance</th>
            </tr>
        </thead>
        <tbody>";

        $request = $pdo->prepare(
            "SELECT
                        id_pays, nom, code_iso, continent, alliance
                    FROM pays
                    WHERE id_pays LIKE :search
                    OR nom LIKE :search
                    OR code_iso LIKE :search
                    OR continent LIKE :search
                    OR alliance LIKE :search"
        );
        $request->bindValue(":search", "%$search_bar%");
        $request->execute();

        while ($agent = $request->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>" .
                "<td>" . $agent["id_pays"] . "</td>" .
                "<td>" . $agent["nom"] . "</td>" .
                "<td>" . $agent["code_iso"] . "</td>" .
                "<td>" . $agent["continent"] . "</td>" .
                "<td>" . $agent["alliance"] . "</td>" .
                "</tr>";
        }
        echo "</tbody></table>";
    }
    ?>

    <?php
    if ($service_toggle) {
        echo "
        <h2>Services</h2>
        <table>
        <thead>
            <tr>
                <th scope=\"col\">id</th>
                <th scope=\"col\">nom</th>
                <th scope=\"col\">pays</th>
                <th scope=\"col\">type</th>
                <th scope=\"col\">quartier général</th>
                <th scope=\"col\">budget annuel</th>
            </tr>
        </thead>
        <tbody>";

        $request = $pdo->prepare(
            "SELECT
                        s.id_service, s.nom, s.type_service, s.quartier_general,
                        s.budget_annuel, p.nom AS pays
                    FROM service s
                    JOIN pays p
                    ON p.id_pays = s.pays_id
                    WHERE id_service LIKE :search
                    OR s.nom LIKE :search
                    OR s.type_service LIKE :search
                    OR s.quartier_general LIKE :search
                    OR s.budget_annuel LIKE :search
                    OR p.nom LIKE :search"
        );
        $request->bindValue(":search", "%$search_bar%");
        $request->execute();

        while ($agent = $request->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>" .
                "<td>" . $agent["id_service"] . "</td>" .
                "<td>" . $agent["nom"] . "</td>" .
                "<td>" . $agent["pays"] . "</td>" .
                "<td>" . $agent["type_service"] . "</td>" .
                "<td>" . $agent["quartier_general"] . "</td>" .
                "<td>" . $agent["budget_annuel"] . "</td>" .
                "</tr>";
        }
        echo "</tbody></table>";
    }
    ?>
</body>

</html>