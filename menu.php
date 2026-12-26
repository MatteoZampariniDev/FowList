<?php 
$pageIsIndex = ((is_numeric(strpos($_SERVER['PHP_SELF'],"index")))? "index": false);
$pageISShowLists = ((is_numeric(strpos($_SERVER['PHP_SELF'],"showLists")))? "showLists": false);
$pageIsDisplayList = ((is_numeric(strpos($_SERVER['PHP_SELF'],"listPrintGet")))? "listPrintGet": false);
$currentUrl = htmlspecialchars($_SERVER['REQUEST_URI'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$menuQuery = htmlspecialchars($linkQuery ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$menuListName = (!$pageIsDisplayList && ($query["loadedListName"] ?? false)) ? "&amp;loadedListName=" . urlencode((string)$query["loadedListName"]) : "";
$menuCost = htmlspecialchars($costArrayStrig ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<header id="main-header">

        <div class="logo">
          <span id="openMenuButtonSpan" class="hamburger" onclick="openNav()">☰</span>
          <a href="index.php?<?=$menuQuery?><?=$menuListName?>"> <img src="img/Card.svg" alt=""> <span id="fowListLogo">FOWList</span></a>
        </div>
        <nav>
        <?php if (!$pageISShowLists) : ?>
          <a href="showLists.php">View all lists</a>
        <?php endif ?>
        <?php if (!$pageIsIndex) :
          if ($pageISShowLists) : ?>
            <a href="index.php?<?=$menuQuery?>">Edit latest List</a>
          <?php else : ?>
            <a href="index.php?<?=$menuQuery?>">Edit List</a>
            <?php if ($pageIsDisplayList) :?>
              <a listPrint href="listPrintGet.php?<?=$menuQuery?><?=$menuListName?><?=$menuCost?>"><img class='buttonImage' src='img/viewList.svg' alt='View List' title='View List'> View List</a>
              <a listPrintBf href="listPrintGetBFStyle.php?<?=$menuQuery?><?=$menuListName?><?=$menuCost?>"><img class='buttonImage' src='img/viewListBF.svg' alt='View List Bf style' title='View List Bf style'> View List BF style</a>
            <?php endif ?>
          <?php endif ?>
        <?php else :?>
          <button type="button" class="menuButton" id="viewListTopButton">
              <img class='buttonImage' src='img/viewList.svg' alt='View List' title='View List'> View List
          </button>
          <button type="button" class="menuButton" id="viewListBFTopButton">
            <img class='buttonImage' src='img/viewListBF.svg' alt='View List Bf style' title='View List Bf style'> View List BF style
          </button>

        <?php endif ?>
        <a id="teamlLink" href="list_all_teams.php">Find Team</a>
          <a id="manualLink" href="https://github.com/fowlist/FowList/wiki/User-Manual">User manual</a>
          <a id="tyLink" href="ty">WWIII team yankee</a>
          <?php if ($pageIsDisplayList) : ?>
            <span class="printButton" value="" onClick="window.print();">Print the page</span>

        <?php endif ?>
        
        </nav>
          <?php  if (!$pageISShowLists&&!$pageIsIndex) : ?>
            <div class="rearrangeSwitch">
            <!--<button id="generatePdfButton">save pdf</button>-->
            <label for="dragToggleSwitch" class="switch">
              Rearrange:
            </label>
            <input id="dragToggleSwitch" type="checkbox">
          </div>
          <?php else : ?>
            <div class="pointsSpacer"> </div>
          <?php endif ?>

    </header>
<nav class="sidebar" id="sidebar">
  <span id="navClosebtn" class="closebtn" onclick="closeNav()">&times;</span>
  <?php if (($userID ?? "") != "" && $pageIsIndex): ?>
  <!-- Trigger -->
  <button type="submit"  onclick="openSaveLoad()" class="btn" >Save / Load</button>
  <button type="submit"  onclick="openSettings()" class="btn" >Settings</button>

<?php endif ?>

  <form id="loginForm" method="post" action="<?=$currentUrl?>">
  <?php if ( $pageIsIndex): ?>
        <div class="input-group">

      </div>

<?php endif ?>


    <?php if (!$pageIsIndex) :
        if ($pageISShowLists) : ?>
        <div class="input-group">
          <a href="index.php?<?=$menuQuery?>">Edit latest List</a>
        </div>
          
        <?php else : ?>
          <div class="input-group">
            <a href="index.php?<?=$menuQuery?>">Edit List</a>
          </div>
          
          <?php if ($pageIsDisplayList) :?>
            <div class="input-group">
              <a listPrint href="listPrintGet.php?<?=$menuQuery?><?=$menuListName?><?=$menuCost?>">View List</a>
            </div>
            <div class="input-group">
              <a listPrintBf href="listPrintGetBFStyle.php?<?=$menuQuery?><?=$menuListName?><?=$menuCost?>">View List BF style</a>
            </div>
            
            
          <?php endif ?>
        <?php endif ?>
      <?php endif ?>
    <?php
    if (($userID??"na")=="") {
      ?>
      <div class="input-group">
        <label>Username</label><br>
        <input type="text" name="username">
      </div>
      <div class="input-group">
        <label>Password</label><br>
        <input type="password" name="password">
      </div>
      <div class="input-group">
        <button type="submit" class="btn" name="login_user">Login</button>
      </div>
      <div class="input-group">
        Not a member?
        <a href="createUser.htm">Sign Up</a>
      </div>   
      <div class="input-group">
        Forgot password?
        <a href="initiate_reset_password.php"> Reset password</a>
      </div>  
        
      <?php
      if (isset($_SESSION['success'])) {
        echo "<div class='input-group'>" . htmlspecialchars($_SESSION['success'], ENT_QUOTES, 'UTF-8') . "</div> ";
      }
      
    } else {
 ?>
      <a href="mailto:fowlistfeedback@gmail.com">Feedback</a>
      <div class="input-group">
      <a class="bmc-btn" target="_blank" href="https://buymeacoffee.com/Fowlist">
        <img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" alt="support us" title="support us" width="150"></a>
      </div>
      <div class="input-group">
        <button type="submit" class="btn" name="logout_user">Logout</button>
      </div>

      <?php
      if (isset($_SESSION['success'])) {
        echo "<div class='input-group'>" . htmlspecialchars($_SESSION['success'], ENT_QUOTES, 'UTF-8') . "</div> ";
      }
    }
    ?>
  </form>
  <a href="https://breakthroughassault.co.uk/category/podcast/shoot-and-scoot/">    <div class="sponsor">
        <div>
        <img src="https://breakthroughassault.co.uk/wp-content/uploads/2022/07/newlogo_big-150x150.png" alt="shoot and scoot" style="width: 100px;">
        </div>
        <div>
        Thanks to Shoot and scoot podcast for sponsoring the site.
        </div>

        </div></a>
        <div class="disclaimer">Disclamer:<br>
        This is a free unofficial alternative tool/ app to generate lists/ build your army for flames of war. It is a complement to the books and cards, bought either physical or from here: <a href="https://forces.flamesofwar.com">the official tool</a>. For validating lists for tournament play use official tool.</div>
          <div class="theme-selector">
<label for="theme">Theme: </label>
<select id="theme" onchange="changeTheme(this.value)">
  <option value="default">Default</option>
  <option value="modern">Modern</option>
  <option value="printer-friendly">Printer Friendly</option>
  <option value="dark">Dark</option>
  <option value="german">German</option>
  <option value="american">American</option>
  <option value="british">British</option>
  <option value="soviet">Soviet</option>
  <option value="finnish">Finnish</option>
  <option value="hungarian">Hungarian</option>
  <option value="romanian">Romanian</option>
  <option value="italian">Italian</option>
</select>
</div>
        </nav>
      
<?php if (($userID ?? "") != "") : ?>
<form id="saveListForm" method="post" action="<?=$currentUrl?>">
<input type="hidden" name="csrf" value="<?=htmlspecialchars($_SESSION['csrf'] ?? '', ENT_QUOTES, 'UTF-8')?>">
<!-- Overlay -->
<div id="saveLoadOverlay" class="overlay hidden">
  <div class="overlay-content">

    <div class="overlay-header">
      
      <h2>Manage Lists<span class="close-btn" onclick="closeSaveLoad()">&times;</span></h2>
    </div>
    <div class="overlay-body">

    <!-- Load / Update -->
    <div class="section">
      <h3>Existing Lists</h3>
      <p>Choose one to update or load.</p>
<div class="list-filter">
  <input type="text" id="listFilterInput" placeholder="Filter lists...">
</div>
        <?php if (isset($usersListsList)) echo generateListFrameHTML("listNameList", $usersListsList, "list"); ?>
<input type="hidden" id="updated_url" name="updated_url" value="<?=$currentUrl?>">
      <div class="actions">
        <button type="submit" name="updateSelected">Update selected</button>
        <button type="submit" name="loadSelected">Load selected</button>
      </div>
    </div>

    <!-- Save New -->
    <div class="section">
      <h3>Save as New</h3>
      <input type="text" name="listName" placeholder="Enter new list name">
      <button type="submit" name="save_url">Save new list</button>
    </div>

              <!-- Event association -->
    <div class="section">
      <h3>Event</h3>
      <p>Select an event to associate this list with.</p>
  <!-- Existing events -->

    <?php if (isset($usersEventList)) echo generateListFrameHTML("listEventList", $usersEventList, "event"); ?>


  <!-- Free field -->
  <div class="input-group">
    <label for="customEvent">Or create new event:</label>
    <input type="text" name="customEvent" id="customEvent" placeholder="Enter event name">
  </div>
    </div>
    </div>



  </div>
</div>
        </form>
        
<!-- Settings Modal -->
<div id="settingsOverlay" class="overlay hidden">
  <div class="overlay-content">
    <div class="overlay-header">
      <h2>Settings<span class="close-btn" onclick="closeSettings()">&times;</span></h2>
    </div>
    <div class="overlay-body">
      <form id="settingsForm" method="post" action="<?=$currentUrl?>">
        <input type="hidden" name="csrf" value="<?=htmlspecialchars($_SESSION['csrf'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <div class="section">
          <h3>Display Preferences</h3>
          
          <div class="input-group">
            <label for="dpPresetsSelect">Default Points Preset:</label>
            <select id="dpPresetsSelect" name="dpPresets">
              <option value="Book">Book</option>
              <option value="Latest">Latest</option>
            </select>
            <small>Choose how formation points are calculated by default</small>
          </div>

          <div class="actions">
            <button type="submit" name="save_settings" class="btn">Save Settings</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif ?>
        
    <?php if ($pageIsIndex) : ?>
          <div id="pointsOnTop" costArray="<?=htmlspecialchars(json_encode($dataToTransfer))?>">
            <div class='Points'>
              <div>
                  <?=array_sum($formationCost)+$listCardCost?> points 
              </div>
            </div>
          </div>
    <?php endif ?>
<script>
function openNav() {
    document.getElementById("sidebar").classList.add("open");
    document.getElementById("navClosebtn").classList.add("open");
}
function closeNav() {
    document.getElementById("sidebar").classList.remove("open");
    document.getElementById("navClosebtn").classList.remove("open");
}

  // Set a cookie
  function setCookie(name, value, days) {
      const expires = new Date(Date.now() + days * 86400000).toUTCString();
      document.cookie = `${name}=${value}; expires=${expires}; path=/`;
  }

  // Get a cookie
  function getCookie(name) {
      const match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
      return match ? match[2] : null;
  }

  // Change theme and save to cookie
  function changeTheme(theme) {
      document.body.setAttribute('data-theme', theme);
      setCookie('theme', theme, 30); // Save theme for 30 days
      updateNationSpecificTheme();
  }
  function updateNationSpecificTheme() {
    const theme = document.body.getAttribute('data-theme');
    const nationDivs = document.querySelectorAll('.platoon, .blackbox, h2, h3, th, .header, .collapsible, .forceCard label');

    nationDivs.forEach(div => {
      if (theme === 'default'||theme === 'modern') {
          // Remove the override class when the default theme is active
          div.classList.remove('theme-overridden');
      } else {
          // Add the override class for other themes
          div.classList.add('theme-overridden');
      }
    });
  }
  // Load saved theme from cookie on page load
  document.addEventListener('DOMContentLoaded', () => {
  const savedTheme = getCookie('theme') || 'default';
      document.body.setAttribute('data-theme', savedTheme);
      document.getElementById('theme').value = savedTheme;
      updateNationSpecificTheme();
      
  });

  function openSaveLoad() {
  const overlay = document.getElementById("saveLoadOverlay");
  if (!overlay) return;
  overlay.classList.remove("hidden");
};

function closeSaveLoad() {
  const overlay = document.getElementById("saveLoadOverlay");
  if (!overlay) return;
  overlay.classList.add("hidden");
};
const filterInput = document.getElementById('listFilterInput');

if (filterInput) {
filterInput.addEventListener('input', () => {
  const filter = filterInput.value.toLowerCase();

  document.querySelectorAll('.list-item').forEach(item => {
    const text = item.querySelector('.list-text').textContent.toLowerCase();
    const nation = item.dataset.nation.toLowerCase();
    const period = item.dataset.period.toLowerCase();
    const event = item.dataset.event.toLowerCase();

    if (text.includes(filter) || nation.includes(filter) || period.includes(filter) || event.includes(filter)) {
      item.style.display = '';
    } else {
      item.style.display = 'none';
    }
  });
});
}

function openSettings() {
  const overlay = document.getElementById("settingsOverlay");
  const select = document.getElementById("dpPresetsSelect");
  if (!overlay || !select) return;
  overlay.classList.remove("hidden");
  // Load current dpPresets value if available
  const currentDpPresets = getCookie('dpPresets') || '<?=isset($user["dpPresets"]) ? $user["dpPresets"] : "Book"?>';
  select.value = currentDpPresets;
}

function closeSettings() {
  const overlay = document.getElementById("settingsOverlay");
  if (!overlay) return;
  overlay.classList.add("hidden");
}

// Handle settings form submission via JavaScript
document.addEventListener('DOMContentLoaded', () => {
  const settingsForm = document.getElementById('settingsForm');
  if (settingsForm) {
    settingsForm.addEventListener('submit', (e) => {
      e.preventDefault();
      
      const dpPresets = document.getElementById('dpPresetsSelect').value;
      const formData = new FormData();
      formData.append('save_settings', '1');
      formData.append('dpPresets', dpPresets);
      formData.append('csrf', settingsForm.querySelector('[name=csrf]').value);
      
      console.log('Submitting settings:', { dpPresets });
      
      fetch(window.location.href, {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        console.log('Response from server:', data);
        
        if (data.success) {
          // Save to cookie for immediate use
          setCookie('dpPresets', dpPresets, 30);
          closeSettings();
          alert('Settings saved successfully!');
        } else {
          alert('Error: ' + (data.error || 'Unknown error'));
        }
      })
      .catch(error => {
        console.error('Error saving settings:', error);
        alert('Failed to save settings: ' + error);
      });
    });
  }
});
</script>