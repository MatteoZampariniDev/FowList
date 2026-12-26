<?php

function generateListArray($results, $conn,$Periods=[["period"=>"LW"]]) {
    foreach ($Periods as $key => $value) {
            $Books[$value["period"]] = $conn[$value["period"]]->query("
                SELECT  * 
                FROM    nationBooks");
    }
    $sqlTempStatement = [];
    $first = [];
    $listArray =[];
    foreach ($results as $listKey => $row) {
        $parts = parse_url($row['url']);
        parse_str($parts['query'] ?? '', $query);
        // drop array parameters (x[]=) and default the keys a saved url may lack
        $query = array_filter($query, 'is_string') + ["pd"=>"","ntn"=>"","Book"=>""];
        $listArray[$listKey] = $row;
        $listArray[$listKey]["BookName"] = "";
        $listArray[$listKey]['query'] = $query;
        $platoons =[];
        $boxes =[];
        $listArray[$listKey]["ShortBookName"] = "";
        $listArray[$listKey]["pd"] = "";
        foreach (($Books[$query["pd"]] ?? null) ?: [] as $bookKey => $value) {
            if ($value['code']==$query["Book"]) {
                $listArray[$listKey]["BookName"] = $value["Book"];
                $listArray[$listKey]["pd"] = $value["periodLong"];
                $temp = strtok($value["Book"],":");
                $listArray[$listKey]["ShortBookName"] = strpos($temp,"Force")?substr($temp,0,strpos($temp,"Force")):$temp;  
            }
        }
        // name and event are user text inside a query string: encode them
        $event = trim($row["tournament"]??"");
        $loadedName = rawurlencode(trim($row['name']??"") . (in_array($event, ["","0","none"], true) ? "" : ":" . $event));
        $listArray[$listKey]["urlNew"] = $row['url']."&loadedListName=" . $loadedName;
        $listArray[$listKey]["urlToListNew"] = $row['urlToList']."&loadedListName=" . $loadedName;
        $listArray[$listKey]["urlToListNewBF"] = str_replace("listPrintGet.php","listPrintGetBFStyle.php",$listArray[$listKey]["urlToListNew"] );
        for ($formations=0; $formations < 6; $formations++) { 
            if (!empty($query["F{$formations}"]) && isset($conn[$query["pd"]])) {
                $sqlTempStatement[$query["pd"]] = ($sqlTempStatement[$query["pd"]]??"") . (!($first[$query["pd"]]??true)?" OR ":"") . "code LIKE '". $conn[$query["pd"]]->real_escape_string($query["F{$formations}"]) . "'";
                $listArray[$listKey]["FormationCode"][] = $query["F{$formations}"];
                $first[$query["pd"]] = False;
            }
        }
        foreach ($query as $key => $value) {

            if ((strlen($value)==5&&is_numeric(substr($value,2,3)))|| (is_numeric(strpos($value,"CC"))&& is_numeric(strpos(" {$key}","F")) && strlen($value)==7 && is_numeric(substr($value,4,3)))) {
                $boxes[$key] = $value;
                if (!in_array($value, $platoons)) {
                    $platoons[] = $value;
                }
                
            }
        }
        $listArray[$listKey]['platoons'] = $platoons;
        $listArray[$listKey]['boxes'] = $boxes;

    }
    foreach ($Periods as $key => $value) {
        if (empty($sqlTempStatement[$value["period"]])) {
            continue;
        }
        $Formations[$value["period"]] = $conn[$value["period"]]->query(
            "SELECT  * 
             FROM    formations 
             WHERE   formations.title NOT LIKE '%Support%'
             AND {$sqlTempStatement[$value["period"]]}");
    }

         
    foreach ($listArray as $key => $row) {
        foreach ($row["FormationCode"]??[] as $formationCodes) {
            foreach (($Formations[$row['query']["pd"]] ?? null) ?: [] as $value) {
                if ($formationCodes == $value["code"]) {
                    $listArray[$key]["Formation"][] = $value;
                }
            }
        }
    }
    return $listArray;
}

function generateShowListRows($listArray) {
    ob_start();

    foreach ($listArray as $key => $row) {
        // name, event and url parts are user input: escape once, before printing
        foreach (["urlNew","urlToListNew","urlToListNewBF","name","cost","saveDate","tournament"] as $field) {
            $row[$field] = htmlspecialchars((string)($row[$field] ?? ''), ENT_QUOTES, 'UTF-8');
        }
        foreach (["pd","ntn"] as $field) {
            $row['query'][$field] = htmlspecialchars((string)($row['query'][$field] ?? ''), ENT_QUOTES, 'UTF-8');
        }
        ?>
<tr id="<?=$row['id']?>" data-codes="<?=htmlspecialchars(json_encode($row['platoons']))?>" data-boxes="<?=htmlspecialchars(json_encode($row['boxes']??""))?>" data-formations="<?=htmlspecialchars(json_encode($row["Formation"]??""))?>">
    <td class="row-header" data-skip-filter>
        <div class="mobile-controls">
            <input type="checkbox" class="row-checkbox" name="selectedIds[]" value="<?=$row['id']?>">
            <div class="mobileRowControlls">
                <button class="save-btn" style="display: none;" data-id="<?=$row['id']?>">Save</button>
                <img class="period insignia" src="img/<?= $row['query']["pd"] ?>.svg" alt="">
                <img class="insignia" src="img/<?= $row['query']["ntn"] ?>.svg" alt="">
                <div class="bookName"><?= $row["ShortBookName"] ?></div>
                <button class="edit-button" data-id="<?=$row['id']?>">
                    <img class='buttonImage' src="img/inspectList.svg" alt="Edit Metadata/Inspect List" title="Edit Metadata/Inspect List">
                </button>
                <a class="set-list-number" href="<?=$row['urlNew']?>" data-id="<?=$row['id']?>"><img class='buttonImage' src="img/editList.svg" alt="Edit List" title="Edit List"></a>
                <?php if (!empty($row["urlToList"])) { ?> 
                    <a href="<?=$row['urlToListNew']?>" class='set-list-number' data-id="<?=$row['id']?>"><img class='buttonImage' src='img/viewList.svg' alt='View List' title='View List'></a>
                    <a href="<?=$row['urlToListNewBF']?>" class='set-list-number' data-id="<?=$row['id']?>"><img class='buttonImage' src='img/viewListBF.svg' alt='View List Bf style' title='View List Bf style'></a>
                <?php } ?>
            </div>
        </div>
    </td>
    <td data-skip-filter id="checkbox">
        <input type="checkbox" class="row-checkbox" name="selectedIds[]" value="<?=$row['id']?>">
        <button class="save-btn" style="display: none;" data-id="<?=$row['id']?>">Save</button>
    </td>
    <td data-label="Period/Nation" id="period">
        <img class="period insignia" src="img/<?= $row['query']["pd"] ?>.svg" alt="">
        <div style="display:none;"><?= substr($row["pd"], 0, 1) ?></div>
        <?= $row['query']["ntn"] ?>
    </td>
    <td data-label="Book/Front" id="Book">
        <img class="insignia" src="img/<?= $row['query']["ntn"] ?>.svg" alt="">
        <?= $row["ShortBookName"] ?>
    </td>
    <td data-label="Formation (points)" id="formation">
        <div class="MSI">
            <div>
                <?= ($row["Formation"]??false)?$row["Formation"][0]["motivSkillHitOn"]:"" ?>
            </div>
        </div>
        <a href="<?= $row['urlToListNew'] ?>" data-points="<?= $row['cost'] ?>"><?= ($row["Formation"]??false)?$row["Formation"][0]["title"]:"" ?></a>
    </td>
    <td data-label="List Name" id="name-<?=$row['id']?>">
        <span class="rowControlls">
            <button class="edit-button" data-id="<?=$row['id']?>">
                <img  class='buttonImage'  src="img/inspectList.svg" alt="Edit Metadata/Inspect List" title="Edit Metadata/Inspect List">
            </button>
            <a class="set-list-number" href="<?=$row['urlNew']?>" data-id="<?=$row['id']?>"><img class='buttonImage' src="img/editList.svg" alt="Edit List" title="Edit List"></a>
            <?php if (!empty($row["urlToList"])) { ?> 
                <a href="<?=$row['urlToListNew']?>" class='set-list-number' data-id="<?=$row['id']?>"><img class='buttonImage' src='img/viewList.svg' alt='View List' title='View List'></a>
                <a href="<?=$row['urlToListNewBF']?>" class='set-list-number' data-id="<?=$row['id']?>"><img class='buttonImage' src='img/viewListBF.svg' alt='View List Bf style' title='View List Bf style'></a>
            <?php } ?>
        </span>
        <span contenteditable="true" class="nameField"><?= trim($row['name']) ?></span>
    </td>
    <td data-label="Points" id="points">
        <?= $row['cost'] ?>
    </td>
    <td data-label="Save date" id="saveDate">
        <?= (!empty($row["saveDate"]) && $row["saveDate"] != "0000-00-00") ? $row["saveDate"] : " " ?>
    </td>
    <td data-label="Event" id="event-<?=$row['id']?>" contenteditable="true"><?= $row['tournament'] != "0" ? trim($row['tournament']) : " "?></td>
</tr>
    <?php
    }

    $html = ob_get_clean();

    return $html;
}
