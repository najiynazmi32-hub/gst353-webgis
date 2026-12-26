<?php if (!isset($page)) { http_response_code(404); exit; } ?>

<?php if ($page === 'home'): ?>
    <h2>Welcome to GeoCampus</h2>
    <p>Explore spatial data and submit location-based reports.</p>
    <a class="button" href="index.php?page=<?= signed_in() ? 'map' : 'login' ?>">Explore WebGIS</a>

<?php elseif ($page === 'login' || $page === 'signup'): ?>
    <h2><?= $page === 'login' ? 'Login' : 'Create an account' ?></h2>
    <form class="panel" method="post" action="account.php">
        <?php csrf_field(); ?>
        <label>Username
            <input name="username" required maxlength="50">
        </label>
        <label>Password
            <input name="password" type="password" required minlength="8" maxlength="72"
                autocomplete="<?= $page === 'signup' ? 'new-password' : 'current-password' ?>">
        </label>
        <button name="action" value="<?= h($page) ?>">Continue</button>
    </form>

<?php elseif ($page === 'dashboard'): ?>
    <h2>Dashboard</h2>
    <div class="cards">
        <div class="panel">
            <h3>My spatial reports</h3>
            <strong><?= h($count ?? 'Unavailable') ?></strong>
        </div>
        <div class="panel">
            <h3>Spatial data</h3>
            <p>PostGIS layers</p>
            <a class="button" href="index.php?page=map">Open map</a>
        </div>
        <div class="panel">
            <h3>New report</h3>
            <p>Submit location &amp; photo</p>
            <a class="button" href="index.php?page=report">Add report</a>
        </div>
    </div>

<?php elseif ($page === 'map'): ?>
    <h2>Interactive Map</h2>
    <div class="tools">
        <button id="resetMap" type="button">Reset map</button>
        <button id="zoomData" type="button">Zoom to spatial data</button>
        <button id="showReports" type="button">Refresh / zoom reports</button>
    </div>
    <p id="mapInfo" role="status">Select a feature or click the map.</p>
    <div id="map"></div>

<?php elseif ($page === 'report'): ?>
    <h2>Spatial Reporting</h2>
    <p>Click a location on the map, enter details and attach one image.</p>
    <div id="reportMap"></div>
    <form class="panel" action="save_report.php" method="post" enctype="multipart/form-data">
        <?php csrf_field(); ?>
        <label>Latitude <input id="lat" name="lat" readonly required></label>
        <label>Longitude <input id="lon" name="lon" readonly required></label>
        <label>Title <input name="title" required maxlength="100"></label>
        <label>Description <textarea name="description" required maxlength="1000"></textarea></label>
        <label>Photo (JPEG/PNG, max 2 MB)
            <input id="photo" type="file" name="photo" accept="image/jpeg,image/png" required>
        </label>
        <img id="preview" alt="Selected photo preview" hidden>
        <button type="submit">Submit report</button>
    </form>
<?php endif; ?>