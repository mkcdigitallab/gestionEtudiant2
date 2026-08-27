<?php

$pagination = $pagination ?? new \gestionEtudiant2\Core\Pagination(1, 3, 0);

$etudiants = $etudiants ?? [];
$classes = $classes ?? [];
$statuts = $statuts ?? [];
$total = $total ?? 0;

/**
 * Construit une URL de pagination qui conserve les filtres actifs
 * (recherche, classe, statut) et change seulement le numéro de page.
 * Tout se fait via de simples liens <a href="..."> : aucun JavaScript.
 */
function urlPage(int $page): string
{
    $params = $_GET;
    $params['page'] = $page;

    return '?' . http_build_query($params);
}

?>

<!DOCTYPE html>
<html lang="fr">
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Élèves & inscriptions — École Primaire Al Amal</title>

<style>
:root{
    --green:#087455;
    --green-dark:#075c46;
    --green-light:#eaf7f2;
    --text:#17352d;
    --muted:#7b8b85;
    --border:#e5ece9;
    --bg:#f5f8f7;
    --white:#fff;
    --shadow:0 10px 30px rgba(20,55,45,.06);
    --radius:16px;
}

*{box-sizing:border-box;margin:0;padding:0}

body{
    font-family:Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",Arial,sans-serif;
    background:var(--bg);
    color:var(--text);
    font-size:13px;
}

button,input,select{font:inherit}
button{cursor:pointer}
svg{display:block}

/* HEADER */
.header{
    height:72px;
    background:rgba(255,255,255,.96);
    border-bottom:1px solid var(--border);
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 38px;
    position:sticky;
    top:0;
    z-index:20;
}

.brand{
    display:flex;
    align-items:center;
    gap:12px;
}

.brand-mark{
    width:38px;
    height:38px;
    border-radius:11px;
    background:var(--green);
    color:white;
    display:grid;
    place-items:center;
    box-shadow:0 5px 15px rgba(8,116,85,.2);
}

.brand-text strong{
    display:block;
    font-size:12px;
    letter-spacing:.8px;
}

.brand-text span{
    display:block;
    margin-top:2px;
    color:#9aa7a2;
    font-size:10px;
}

.header-right{
    display:flex;
    align-items:center;
    gap:12px;
}

.year{
    display:flex;
    align-items:center;
    gap:8px;
    padding:9px 13px;
    border:1px solid var(--border);
    border-radius:12px;
    background:white;
    color:#52635d;
    font-weight:600;
}

.status-dot{
    width:7px;
    height:7px;
    background:#16a56f;
    border-radius:50%;
    box-shadow:0 0 0 4px #e9f8f1;
}

.icon-button{
    width:40px;
    height:40px;
    border:1px solid var(--border);
    background:white;
    border-radius:11px;
    display:grid;
    place-items:center;
    color:#71817b;
}

.profile{
    display:flex;
    align-items:center;
    gap:10px;
    padding-left:4px;
}

.avatar{
    width:38px;
    height:38px;
    border-radius:12px;
    background:#dff1ea;
    color:var(--green);
    display:grid;
    place-items:center;
    font-weight:800;
}

.profile-info strong{
    display:block;
    font-size:12px;
}

.profile-info span{
    display:block;
    color:#9aa7a2;
    font-size:10px;
    margin-top:2px;
}

/* PAGE */
.container{
    max-width:1440px;
    margin:auto;
    padding:38px 42px 55px;
}

.breadcrumb{
    display:flex;
    align-items:center;
    gap:8px;
    color:#9aa7a2;
    font-size:11px;
    margin-bottom:18px;
}

.breadcrumb strong{color:var(--green)}

.page-head{
    display:flex;
    justify-content:space-between;
    align-items:flex-end;
    gap:30px;
    margin-bottom:28px;
}

.eyebrow{
    color:var(--green);
    font-size:10px;
    font-weight:800;
    letter-spacing:1.7px;
    text-transform:uppercase;
    margin-bottom:8px;
}

h1{
    font-size:31px;
    line-height:1.15;
    letter-spacing:-.8px;
    color:#12352c;
}

.description{
    color:#7b8984;
    margin-top:9px;
    max-width:650px;
    line-height:1.6;
}

.primary-button{
    border:0;
    background:var(--green);
    color:white;
    padding:13px 18px;
    border-radius:12px;
    display:flex;
    align-items:center;
    gap:9px;
    font-weight:700;
    box-shadow:0 8px 20px rgba(8,116,85,.17);
    transition:.2s;
}

.primary-button:hover{
    background:var(--green-dark);
    transform:translateY(-1px);
}

/* STATS */
.stats{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:14px;
    margin-bottom:22px;
}

.stat-card{
    background:white;
    border:1px solid var(--border);
    border-radius:var(--radius);
    padding:18px;
    box-shadow:var(--shadow);
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.stat-label{
    color:#8a9893;
    font-size:11px;
    margin-bottom:7px;
}

.stat-number{
    font-size:25px;
    font-weight:800;
    color:#173d32;
}

.stat-icon{
    width:43px;
    height:43px;
    border-radius:13px;
    display:grid;
    place-items:center;
}

.stat-green{background:#eaf7f2;color:#087455}
.stat-blue{background:#edf5fc;color:#4383b7}
.stat-yellow{background:#fff7e7;color:#b78322}
.stat-red{background:#fff0ee;color:#c65b4d}

/* QUICK ACTIONS */
.section-title{
    font-size:12px;
    font-weight:800;
    color:#40534c;
    margin-bottom:11px;
}

.actions{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:13px;
    margin-bottom:22px;
}

.action{
    background:white;
    border:1px solid var(--border);
    border-radius:15px;
    min-height:78px;
    padding:13px;
    display:flex;
    align-items:center;
    gap:12px;
    transition:.2s;
    box-shadow:0 5px 20px rgba(20,55,45,.025);
}

.action:hover{
    transform:translateY(-2px);
    border-color:#cfe0da;
    box-shadow:var(--shadow);
}

.action-icon{
    flex:0 0 43px;
    width:43px;
    height:43px;
    border-radius:13px;
    display:grid;
    place-items:center;
}

.green{background:#eaf7f2;color:#087455}
.purple{background:#f2edfb;color:#8260bd}
.blue{background:#edf5fc;color:#4284be}
.yellow{background:#fff7e8;color:#bc8a27}

.action-content{
    flex:1;
}

.action-content strong{
    display:block;
    color:#30483f;
    font-size:12px;
    margin-bottom:4px;
}

.action-content span{
    color:#99a6a1;
    font-size:10px;
}

.action-arrow{
    color:#aab5b1;
}

/* FILTERS */
.toolbar{
    background:white;
    border:1px solid var(--border);
    border-radius:15px;
    padding:12px;
    display:flex;
    align-items:center;
    gap:9px;
    margin-bottom:14px;
    box-shadow:var(--shadow);
}

.search-box{
    flex:1;
    min-width:220px;
    position:relative;
}

.search-box svg{
    position:absolute;
    left:13px;
    top:50%;
    transform:translateY(-50%);
    color:#9aa8a3;
}

.search{
    width:100%;
    height:42px;
    border:1px solid #dce5e1;
    border-radius:11px;
    padding:0 14px 0 40px;
    outline:none;
    color:#29453d;
    background:#fbfcfc;
}

.search:focus,
select:focus{
    border-color:#9fc9bb;
    box-shadow:0 0 0 3px #eaf7f2;
}

select{
    height:42px;
    border:1px solid #dce5e1;
    border-radius:11px;
    padding:0 12px;
    background:#fbfcfc;
    color:#52635d;
    outline:none;
    min-width:155px;
}

.result-count{
    padding:0 8px;
    white-space:nowrap;
    color:#7d8c86;
}

.result-count strong{color:#26493e}

/* TABLE */
.table-card{
    background:white;
    border:1px solid var(--border);
    border-radius:17px;
    overflow:hidden;
    box-shadow:var(--shadow);
}

.table-wrapper{overflow:auto}

table{
    width:100%;
    border-collapse:collapse;
    min-width:950px;
}

thead{
    background:#fafcfc;
}

th{
    height:46px;
    padding:0 17px;
    text-align:left;
    border-bottom:1px solid var(--border);
    color:#8a9893;
    font-size:9px;
    font-weight:800;
    letter-spacing:.7px;
}

td{
    height:70px;
    padding:0 17px;
    border-bottom:1px solid #edf1ef;
    color:#596b64;
}

tbody tr{
    transition:.15s;
}

tbody tr:hover{
    background:#fbfdfc;
}

.student{
    display:flex;
    align-items:center;
    gap:11px;
}

.student-avatar{
    width:42px;
    height:42px;
    border-radius:12px;
    background:#edf5f2;
    color:#347766;
    display:grid;
    place-items:center;
    font-weight:800;
    font-size:11px;
}

.student-name strong,
.responsible strong,
.class-info strong{
    display:block;
    color:#30483f;
    font-size:12px;
    margin-bottom:4px;
}

.student-name small,
.responsible small,
.class-info small{
    color:#9aa7a2;
    font-size:10px;
}

.matricule{
    font-family:ui-monospace,SFMono-Regular,Menlo,monospace;
    color:#687a73;
    font-size:11px;
}

.badge{
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding:6px 10px;
    border-radius:20px;
    font-size:10px;
    font-weight:700;
}

.badge-dot{
    width:6px;
    height:6px;
    border-radius:50%;
}

.inscrit{
    background:#eaf8f2;
    color:#25815f;
}
.inscrit .badge-dot{background:#2eae7b}

.attente{
    background:#fff7e6;
    color:#b67f19;
}
.attente .badge-dot{background:#d59a2a}

.non{
    background:#fff0ee;
    color:#c45548;
}
.non .badge-dot{background:#d96658}

.view-button{
    width:34px;
    height:34px;
    border:1px solid #dfe8e4;
    background:white;
    border-radius:10px;
    display:grid;
    place-items:center;
    color:#668079;
    transition:.2s;
}

.view-button:hover{
    color:var(--green);
    background:#eef8f4;
    border-color:#cce2d9;
}
.vert{
    background-color: #16a56f;
    color: #dae2df;
}

/* FOOTER */
.table-footer{
    min-height:58px;
    padding:0 17px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    color:#8b9994;
    font-size:10px;
}

.sync{
    display:flex;
    align-items:center;
    gap:7px;
}

.sync-dot{
    width:7px;
    height:7px;
    border-radius:50%;
    background:#29a574;
}

.pagination{
    display:flex;
    align-items:center;
    gap:6px;
}

.page{
    width:31px;
    height:31px;
    border-radius:9px;
    border:1px solid #dfe8e4;
    background:white;
    display:grid;
    place-items:center;
    color:#75857e;
}

.page.active{
    background:var(--green);
    border-color:var(--green);
    color:white;
    font-weight:700;
}

/* EMPTY */
.empty{
    text-align:center;
    padding:55px 20px;
    color:#87958f;
}

.empty svg{
    margin:0 auto 12px;
}

/* MODAL */
.modal{
    position:fixed;
    inset:0;
    background:rgba(11,34,28,.48);
    backdrop-filter:blur(5px);
    display:none;
    align-items:center;
    justify-content:center;
    padding:20px;
    z-index:100;
}

.modal.active{display:flex}

.modal-box{
    width:min(470px,100%);
    background:white;
    border-radius:20px;
    padding:25px;
    box-shadow:0 25px 70px rgba(0,0,0,.18);
    animation:modalIn .18s ease;
}

@keyframes modalIn{
    from{opacity:0;transform:translateY(8px) scale(.98)}
    to{opacity:1;transform:none}
}

.modal-head{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    margin-bottom:18px;
}

.modal-title-wrap{
    display:flex;
    align-items:center;
    gap:12px;
}

.modal-icon{
    width:42px;
    height:42px;
    border-radius:13px;
    background:#eaf7f2;
    color:var(--green);
    display:grid;
    place-items:center;
}

.modal-box h2{
    font-size:19px;
    color:#18382f;
}

.modal-box .modal-subtitle{
    color:#8b9994;
    font-size:10px;
    margin-top:3px;
}

.close{
    width:34px;
    height:34px;
    border:0;
    background:#f4f7f6;
    color:#75847e;
    border-radius:9px;
    display:grid;
    place-items:center;
}

.modal-content{
    padding:15px;
    border:1px solid var(--border);
    background:#fafcfc;
    border-radius:12px;
    color:#64746e;
    line-height:1.6;
}

.modal-footer{
    display:flex;
    justify-content:flex-end;
    margin-top:17px;
}

.secondary-button{
    border:1px solid #dce6e2;
    background:white;
    color:#53655e;
    padding:10px 15px;
    border-radius:10px;
    font-weight:600;
}

/* RESPONSIVE */
@media(max-width:1050px){
    .stats,.actions{
        grid-template-columns:repeat(2,1fr);
    }

    .container{padding:30px 25px 45px}
    .header{padding:0 25px}
}

@media(max-width:720px){
    .header{
        height:64px;
        padding:0 15px;
    }

    .brand-text{display:none}
    .profile-info{display:none}
    .year{padding:8px 10px}

    .container{padding:24px 15px 35px}

    .page-head{
        display:block;
    }

    h1{font-size:26px}

    .primary-button{
        margin-top:18px;
        width:100%;
        justify-content:center;
    }

    .stats{
        grid-template-columns:1fr 1fr;
    }

    .actions{
        grid-template-columns:1fr;
    }

    .toolbar{
        flex-wrap:wrap;
    }

    .search-box{
        flex-basis:100%;
    }

    select{
        flex:1;
        min-width:0;
    }

    .result-count{
        width:100%;
        text-align:right;
        padding-top:3px;
    }
}

@media(max-width:430px){
    .stats{
        grid-template-columns:1fr;
    }

    .header-right{
        gap:7px;
    }

    .icon-button{display:none}
}
</style>
</head>

<body>

<header class="header">

    <div class="brand">
        <div class="brand-mark">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
            </svg>
        </div>

        <div class="brand-text">
            <strong>ÉCOLE PRIMAIRE AL AMAL</strong>
            <span>Administration scolaire</span>
        </div>
    </div>

    <div class="header-right">

        <div class="year">
            <span class="status-dot"></span>
            2026-2027
        </div>

        <button class="icon-button" title="Notifications">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                <path d="M13.7 21a2 2 0 0 1-3.4 0"/>
            </svg>
        </button>

        <div class="profile">
            <div class="avatar">MF</div>
            <div class="profile-info">
                <strong>Mariama Faye</strong>
                <span>Administrateur établissement</span>
            </div>
        </div>

    </div>
</header>


<main class="container">

    <div class="breadcrumb">
        <span>Administration</span>
        <span>›</span>
        <strong>Scolarité</strong>
    </div>


    <section class="page-head">

        <div>
            <div class="eyebrow">Scolarité</div>

            <h1>Élèves & inscriptions</h1>

            <p class="description">
                Gérez les dossiers des élèves, leurs inscriptions et leur affectation
                dans l'établissement.
            </p>
        </div>
<form action="/inscription" method="GET">
    <button class="primary-button" type="submit">

        <svg width="17" height="17" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2"
             stroke-linecap="round">
            <path d="M12 5v14"/>
            <path d="M5 12h14"/>
        </svg>

        Inscrire un élève

    </button>
</form>
    </section>


    <!-- STATISTIQUES -->

    <section class="stats">

        <div class="stat-card">
            <div>
                <div class="stat-label">Total élèves</div>
                <div class="stat-number" id="statTotal"><?= htmlspecialchars($total) ?></div>
            </div>

            <div class="stat-icon stat-green">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
        </div>


        <div class="stat-card">
            <div>
                <div class="stat-label">Inscrits</div>
                <div class="stat-number" id="statInscrits">-</div>
            </div>

            <div class="stat-icon stat-blue">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 6 9 17l-5-5"/>
                </svg>
            </div>
        </div>


        <div class="stat-card">
            <div>
                <div class="stat-label">En attente</div>
                <div class="stat-number" id="statAttente">-</div>
            </div>

            <div class="stat-icon stat-yellow">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 7v5l3 2"/>
                </svg>
            </div>
        </div>


        <div class="stat-card">
            <div>
                <div class="stat-label">Non affectés</div>
                <div class="stat-number" id="statNonAffectes">-</div>
            </div>

            <div class="stat-icon stat-red">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M8 12h8"/>
                </svg>
            </div>
        </div>

    </section>


    <!-- ACTIONS -->

    <div class="section-title">Actions rapides</div>

    <section class="actions">

        <div class="action">

            <div class="action-icon green">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M19 8v6"/>
                    <path d="M16 11h6"/>
                </svg>
            </div>

            <div class="action-content">
                <strong>Inscription</strong>
                <span>Créer un nouveau dossier</span>
            </div>

            <span class="action-arrow">›</span>

        </div>


        <div class="action" >

            <div class="action-icon purple">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 11a8.1 8.1 0 0 0-15.5-3"/>
                    <path d="M4 4v4h4"/>
                    <path d="M4 13a8.1 8.1 0 0 0 15.5 3"/>
                    <path d="M20 20v-4h-4"/>
                </svg>
            </div>

            <div class="action-content">
                <strong>Réinscription</strong>
                <span>Passage à la nouvelle année</span>
            </div>

            <span class="action-arrow">›</span>

        </div>


        <div class="action">

            <div class="action-icon blue">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 19V5"/>
                    <path d="m5 12 7-7 7 7"/>
                    <path d="M5 19h14"/>
                </svg>
            </div>

            <div class="action-content">
                <strong>Transfert entrant</strong>
                <span>Élève venant d'une autre école</span>
            </div>

            <span class="action-arrow">›</span>

        </div>


        <div class="action">

            <div class="action-icon yellow">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 5v14"/>
                    <path d="m19 12-7 7-7-7"/>
                    <path d="M5 5h14"/>
                </svg>
            </div>

            <div class="action-content">
                <strong>Transfert sortant</strong>
                <span>Archiver un départ</span>
            </div>

            <span class="action-arrow">›</span>

        </div>

    </section>


    <!-- FILTRES -->

    <form method="GET">

    <div class="toolbar">

        <div class="search-box">

            <input
                class="search"
                name="search"
                type="search"
                placeholder="Rechercher..."
                value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
            >

        </div>


        <select name="classe">

            <option value="">
                Toutes les classes
            </option>

            <?php foreach ($classes as $classe): ?>

                <option
                    value="<?= $classe->id ?>"
                    <?= (($_GET['classe'] ?? '') == $classe->id)
                        ? 'selected'
                        : '' ?>
                >
                    <?= htmlspecialchars($classe->nomclasse) ?>
                </option>

            <?php endforeach; ?>

        </select>


        <select name="statut">

            <option value="">
                Tous les statuts
            </option>

            <?php foreach ($statuts as $statut): ?>

                <option
                    value="<?= $statut->id ?>"
                    <?= (($_GET['statut'] ?? '') == $statut->id)
                        ? 'selected'
                        : '' ?>
                >
                    <?= htmlspecialchars($statut->nomrole) ?>
                </option>

            <?php endforeach; ?>

        </select>


        <button type="submit" class="result-count vert"  >
            Filtrer
        </button>


        <div class="result-count">

            <strong>
                <?= htmlspecialchars($total) ?>
            </strong>

            élève(s)

        </div>

    </div>

</form>


    <!-- TABLEAU -->

    <section class="table-card">

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>ÉLÈVE</th>
                        <th>MATRICULE</th>
                        <th>CLASSE</th>
                        <th>ÉTABLISSEMENT</th>
                        <th>RESPONSABLE</th>
                        <th>STATUT</th>
                        <th>ACTION</th>
                    </tr>
                </thead>

                
                <tbody id="liste">
<?php foreach ($etudiants as $etudiant): ?>

    <tr>
        <td><?= htmlspecialchars($etudiant->eleves) ?></td>
        <td><?= htmlspecialchars($etudiant->matricule) ?></td>
        <td><?= htmlspecialchars($etudiant->classe) ?></td>
        <td><?= htmlspecialchars($etudiant->etablissement) ?></td>
        <td><?= htmlspecialchars($etudiant->responsable) ?></td>

        <td>
            <span class="badge badge-actif">
                <?= htmlspecialchars($etudiant->statut) ?>
            </span>
        </td>

        <td>
            <button
                class="btn-edit"
                data-id="<?= $etudiant->id ?>"
                title="Modifier">
                ✏️
            </button>

            <button
                class="btn-delete"
                data-id="<?= $etudiant->id ?>"
                title="Supprimer">
                🗑️
            </button>
        </td>
    </tr>

<?php endforeach; ?>

    
</tbody>

</table>

        </div>


        <div class="table-footer">

            <div class="sync">
                <span class="sync-dot"></span>
                Dossiers synchronisés et sauvegardés
            </div>

        <div class="pagination">

    <?php if ($pagination->getPage() > 1): ?>

        <a
            href="<?= htmlspecialchars(urlPage($pagination->getPage() - 1)) ?>"
            class="page"
        >
            ‹
        </a>

    <?php endif; ?>


    <?php foreach ($pagination->getPages() as $pageNumber): ?>

        <a
            href="<?= htmlspecialchars(urlPage($pageNumber)) ?>"
            class="page <?= $pageNumber === $pagination->getPage() ? 'active' : '' ?>"
        >
            <?= $pageNumber ?>
        </a>

    <?php endforeach; ?>


    <?php if ($pagination->getPage() < $pagination->getTotalPages()): ?>

        <a
            href="<?= htmlspecialchars(urlPage($pagination->getPage() + 1)) ?>"
            class="page"
        >
            ›
        </a>

    <?php endif; ?>

</div>

        </div>

    </section>

</main>


<!-- MODAL -->

<div class="modal" id="modal">

    <div class="modal-box">

        <div class="modal-head">

            <div class="modal-title-wrap">

                <div class="modal-icon">

                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M19 8v6"/>
                        <path d="M16 11h6"/>
                    </svg>

                </div>

                <div>
                    <h2 id="titre"></h2>
                    <div class="modal-subtitle">Gestion de la scolarité</div>
                </div>

            </div>

            <button class="close" type="button" aria-label="Fermer">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2"
                     stroke-linecap="round">
                    <path d="M18 6 6 18"/>
                    <path d="m6 6 12 12"/>
                </svg>
            </button>

        </div>


        <div class="modal-content" id="texte"></div>


        <div class="modal-footer">
            <button class="secondary-button" >
                Fermer
            </button>
        </div>

    </div>

</div>




</body>
</html>