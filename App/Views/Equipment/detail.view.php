<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Equipment $item */
/** @var \App\Models\Category|null $category */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
$canReserve = $user->isLoggedIn();
?>
<nav class="breadcrumb" aria-label="Omrvinková navigácia">
    <ol>
        <li><a href="<?= $link->url('home.index') ?>">Domov</a></li>
        <li><a href="<?= $link->url('equipment.index') ?>">Katalóg vybavenia</a></li>
        <li><?php if ($category !== null) { ?><a href="<?= $link->url('category.detail', ['id' => $category->getId()]) ?>"><?= e($category->getName()) ?></a><?php } ?></li>
        <li><?= e($item->getName()) ?></li>
    </ol>
</nav>

<div class="detail-layout">
    <!-- ľavý stĺpec: informácie o vybavení -->
    <article class="detail-main">
        <h1><?= e($item->getName()) ?></h1>
        <p class="detail-meta"><?= e($category?->getName()) ?> &middot; &#9733; 4,6 / 5 &middot; 12 recenzií</p>

        <figure class="photo photo-main">
            <figcaption>Hlavná fotografia vybavenia</figcaption>
        </figure>
        <div class="photo-thumbs">
            <figure class="photo"><figcaption>Celkový pohľad</figcaption></figure>
            <figure class="photo"><figcaption>Detail rámu</figcaption></figure>
            <figure class="photo"><figcaption>Výbava bicykla</figcaption></figure>
        </div>

        <section>
            <h2>O vybavení</h2>
            <p><?= nl2br(e($item->getDescription())) ?></p>
            <table class="params">
                <tbody>
                <tr>
                    <th>Kategória</th>
                    <td><?= e($category?->getName()) ?></td>
                </tr>
                <tr>
                    <th>Cena za deň</th>
                    <td><?= e($item->getFormattedPrice()) ?>&nbsp;&euro;</td>
                </tr>
                <tr>
                    <th>Stav</th>
                    <td><?= e($item->getStatusLabel()) ?></td>
                </tr>
                <tr>
                    <th>Miesto prevzatia</th>
                    <td>Žilina</td>
                </tr>
                </tbody>
            </table>
        </section>

        <section class="card">
            <div class="card-header">
                <h2>Dostupnosť vybavenia</h2>
                <span class="note">Vyberte termín prenájmu</span>
            </div>
            <div class="cal-nav">
                <button type="button" aria-label="Predchádzajúci mesiac">&lsaquo;</button>
                <strong>Október 2026</strong>
                <button type="button" aria-label="Nasledujúci mesiac">&rsaquo;</button>
            </div>
            <table class="calendar">
                <caption class="note">Kalendár obsadenosti na október 2026</caption>
                <thead>
                <tr>
                    <th>Po</th>
                    <th>Ut</th>
                    <th>St</th>
                    <th>Št</th>
                    <th>Pi</th>
                    <th>So</th>
                    <th>Ne</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td class="blank"></td>
                    <td class="blank"></td>
                    <td class="blank"></td>
                    <td title="voľné">1</td>
                    <td title="voľné">2</td>
                    <td title="voľné">3</td>
                    <td title="voľné">4</td>
                </tr>
                <tr>
                    <td title="voľné">5</td>
                    <td title="voľné">6</td>
                    <td title="voľné">7</td>
                    <td title="voľné">8</td>
                    <td title="voľné">9</td>
                    <td title="voľné">10</td>
                    <td title="voľné">11</td>
                </tr>
                <tr>
                    <td title="voľné">12</td>
                    <td title="voľné">13</td>
                    <td title="voľné">14</td>
                    <td title="voľné">15</td>
                    <td title="voľné">16</td>
                    <td title="voľné">17</td>
                    <td title="voľné">18</td>
                </tr>
                <tr>
                    <td class="busy" title="obsadené">19</td>
                    <td class="busy" title="obsadené">20</td>
                    <td class="busy" title="obsadené">21</td>
                    <td title="voľné">22</td>
                    <td class="selected" title="vybrané">23</td>
                    <td class="selected" title="vybrané">24</td>
                    <td class="selected" title="vybrané">25</td>
                </tr>
                <tr>
                    <td title="voľné">26</td>
                    <td class="busy" title="obsadené">27</td>
                    <td class="busy" title="obsadené">28</td>
                    <td class="busy" title="obsadené">29</td>
                    <td title="voľné">30</td>
                    <td title="voľné">31</td>
                    <td class="blank"></td>
                </tr>
                </tbody>
            </table>
            <ul class="legend">
                <li><span class="legend-box"></span>Voľné</li>
                <li><span class="legend-box busy"></span>Obsadené</li>
                <li><span class="legend-box selected"></span>Vybrané &middot; voľné</li>
            </ul>
            <p class="note">Obsadené: 19.&ndash;21. a 27.&ndash;29. 10. &middot; Vybrané: 23.&ndash;25. 10. vrátane</p>
        </section>
    </article>

    <!-- pravý stĺpec: rezervácia a počasie -->
    <div class="detail-side">
        <section class="card">
            <h2>Rezervácia vybavenia</h2>
            <p class="price"><?= e($item->getFormattedPrice()) ?>&nbsp;&euro; / deň</p>
            <p class="note"><?= e($item->getName()) ?></p>
            <?php if ($canReserve) { ?>
                <!-- Formulár s priebežným výpočtom ceny (obsluhuje public/js/reservation.js) -->
                <form action="#" id="reservation-form"
                      data-price-per-day="<?= e($item->getPricePerDay()) ?>"
                      data-available="<?= $item->getStatus() === 'available' ? '1' : '0' ?>">
                    <div class="form-row">
                        <label for="date-from">Dátum od (vrátane)
                            <input type="date" id="date-from">
                        </label>
                        <label for="date-to">Dátum do (vrátane)
                            <input type="date" id="date-to">
                        </label>
                    </div>
                    <label>Poznámka (nepovinné)
                        <textarea rows="3" placeholder="Napr. čas vyzdvihnutia alebo otázka…"></textarea>
                    </label>
                    <div class="status-ok" role="status" id="reservation-status">
                        <strong>Vyberte termín prenájmu</strong>
                        Zvoľte dátum od a dátum do, cena sa vypočíta automaticky.
                    </div>
                    <p class="price-row"><span id="price-days-text">0 dní &times; <?= e($item->getFormattedPrice()) ?>&nbsp;&euro; / deň</span><span id="price-days-total">&ndash;</span></p>
                    <p class="price-row price-total"><span>Celková cena</span><strong id="price-total">&ndash;</strong></p>
                    <button type="submit" class="btn btn-primary btn-block" id="reservation-submit" disabled>Rezervovať</button>
                </form>
            <?php } else { ?>
                <div class="status-ok" role="status">
                    <strong>Pre rezerváciu sa prihláste</strong>
                    Rezervovať môže iba prihlásený zákazník.
                </div>
                <a class="btn btn-primary btn-block" href="<?= $link->url('auth.login') ?>">Prihlásiť sa</a>
                <p class="note">Nemáte účet? <a href="<?= $link->url('auth.register') ?>">Zaregistrujte sa</a>.</p>
            <?php } ?>
            <p class="note">Po odoslaní čaká rezervácia na schválenie správcom. Prevzatie a vrátenie: Žilina.</p>
            <hr>
            <p class="note">Rezervovať môže iba prihlásený zákazník.<br>Pri prekrývaní termínov alebo údržbe je rezervácia zablokovaná.</p>
        </section>

        <section class="card">
            <h2>Počasie &middot; Žilina</h2>
            <p class="note">Ilustračná predpoveď &middot; nejde o živé údaje</p>
            <table class="weather">
                <tbody>
                <tr>
                    <th>Pi 23. 10.</th>
                    <td>Polojasno</td>
                    <td>14 / 7&nbsp;&deg;C</td>
                </tr>
                <tr>
                    <th>So 24. 10.</th>
                    <td>Oblačno</td>
                    <td>13 / 6&nbsp;&deg;C</td>
                </tr>
                <tr>
                    <th>Ne 25. 10.</th>
                    <td>Slabý dážď</td>
                    <td>12 / 8&nbsp;&deg;C</td>
                </tr>
                </tbody>
            </table>
            <p class="note">Teplota cez deň / v noci. Pred výletom si overte aktuálne počasie.</p>
        </section>
    </div>
</div>

<section class="reviews">
    <div class="reviews-header">
        <h2>Recenzie zákazníkov</h2>
        <span>&#9733; 4,6 / 5 &middot; 12 recenzií</span>
    </div>
    <div class="reviews-list">
        <article class="review">
            <header>
                <strong>Martin K.</strong>
                <span>&#9733;&#9733;&#9733;&#9733;&#9733; &middot; 5 / 5</span>
            </header>
            <time datetime="2026-10-12">12. 10. 2026</time>
            <p>Bicykel bol pripravený načas a vo výbornom stave. Na lesných cestách jazdil skvele.</p>
        </article>
        <article class="review">
            <header>
                <strong>Petra M.</strong>
                <span>&#9733;&#9733;&#9733;&#9733;&#9734; &middot; 4 / 5</span>
            </header>
            <time datetime="2026-10-05">5. 10. 2026</time>
            <p>Pohodlný bicykel na víkendový výlet. Oceňujem prilbu aj zámok v cene prenájmu.</p>
        </article>
        <form class="card review-form" action="#">
            <h3>Pridať recenziu</h3>
            <p class="note">Hodnotenie je možné až po vrátení vybavenia.</p>
            <p class="stars" aria-label="Hodnotenie 0 z 5">&#9734; &#9734; &#9734; &#9734; &#9734;</p>
            <textarea rows="3" placeholder="Vaša skúsenosť s vybavením…" aria-label="Text recenzie" disabled></textarea>
            <button type="submit" class="btn" disabled>Odoslať recenziu</button>
        </form>
    </div>
    <a class="btn" href="#">Zobraziť všetky recenzie (12)</a>
</section>

<?php if ($canReserve) { ?>
    <script src="<?= $link->asset('js/reservation.js') ?>?v=<?= filemtime(__DIR__ . '/../../../public/js/reservation.js') ?>"></script>
<?php } ?>