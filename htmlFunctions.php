<?php



function msi($platoonInBox) {
    ob_start();
    if (isset($platoonInBox["motivSkillHitOn"])): ?>

            <div class='MSI'>
                <div>
                    <?=$platoonInBox["motivSkillHitOn"]?>
                </div>
            </div>

    <?php endif;
    $html = ob_get_clean();

    return $html;
}

function platoonTitle($platoonInBox,$formation) {
    ob_start();
     ?>
        <div class="title">
            <span class="insignia nation"><?=$platoonInBox["insignia"]??""?></span>
            <span class="titleGrid">
            <b>
                <?=isset($formation["formationCard"])&&!empty($formation["formationCard"]["title"])?trim($formation["formationCard"]["title"]).": ":""?><?=str_replace(" Force","",$platoonInBox["title"]??"")?>
            </b>
            </span>
            <span class="cardCode"><?=$platoonInBox["platoon"]??""?></span>
            <span><?=msi($platoonInBox)?></span>
        </div>
    <?php
    $html = ob_get_clean();

    return $html;
}

function platoonConfigHTML($platoonInBox,$boxPositionID) {
    ob_start();
    ?>
            <div class="configBox">
                <select 
                    id="<?=$boxPositionID?>"
                    name="<?=$boxPositionID?>c"
                    class="select-element"
                    currentCost="<?=$platoonInBox["configCost"]?>">
                <?php foreach ($platoonInBox["config"] as $shortID => $config) {?>
                    <option 
                    <?=($config["selected"]??false)?"selected":""?> 
                    value="<?=$shortID?>" 
                    cost="<?=$config["cost"]?>" 
                    teamsNumbers="<?=htmlspecialchars(json_encode($config["teamsInSelectedConfig"]??[]))?>"
                    nrOfTeams="<?=$config["nrOfTeams"]?>">
                    <?=$config["configuration"]?> <?=$config["cost"]?> points</option>
                <?php } ?>
                </select>
            </div>
    <?php 
    $html = ob_get_clean();

    return $html;
}

function cardConfigHTML($cardItem,$cardItemNumbers) {

    ob_start();

    ?>
        <?php if (!$cardItem["limited"]): ?>
            <select name='<?=$cardItem["code"]?>' id='fCd-<?=$cardItem["code"]?>ddown1' class="configBox">
            <?php for ($i=0; $i < ($cardItemNumbers>12?12:$cardItemNumbers)+5; $i++): ?>
                <option <?=($cardItemNumbers==$i??false)?"selected":""?>  value="<?=$i?>" cost="<?=$i*($cardItem["price"]??$cardItem["cost"])?>"><?=$i?> cards (<?=$i*($cardItem["price"]??$cardItem["cost"])?> points)</option>
            <?php endfor ?>
            </select>

        <?php endif ?>
        <span class='left'><?=$cardItem["notes"]?></span>
        <div class='Points'>
            <div>
            <?=$cardItem["totalPrice"]??$cardItem["price"]??$cardItem["cost"]?> point<?=($cardItem["totalPrice"]??$cardItem["price"]??$cardItem["cost"])>1?"s":""?>
            </div>
        </div>
    <?php
    $html = ob_get_clean();
    return $html;
}


function boxOptionPrintHTML($platoonInBox,$boxPositionID) {
    ob_start();
    if (!empty($platoonInBox["Options"])): ?>
        <div class="optionBox">
        <?php foreach ($platoonInBox["Options"] as $optionNr => $options):
            if (empty($options["dDAlternatives"])) { continue; }

            if (count($options["dDAlternatives"])>1||$options["dDAlternatives"][0]["numberaction"] == "up to half") { ?>
                <?=$options["description"]?>
                <?=$options["dDAlternatives"][0]["dynamicPoints"]?"(dynamic: {$options["dDAlternatives"][0]["dynamicPoints"]}p {$options["dDAlternatives"][0]["eachPrice"]})":""?>
                <br>
                <select 
                <?=($options["dDAlternatives"][0]["disabled"])?"disabled":""?>
                    id="<?=$boxPositionID?>box-Op<?=$optionNr?>" 
                    name="<?=$boxPositionID?>Op<?=$optionNr?>" 
                    currentCost="<?=$options["thisCost"]??"0"?>"
                    cost="<?=$options["dDAlternatives"][0]["price"]??"0"?>"
                    removeTeam="<?=$options["dDAlternatives"][0]["removeTeam"]??""?>"
                    addTeams="<?=$options["dDAlternatives"][0]["teams"]??""?>"
                    action="<?=strtoupper($options["dDAlternatives"][0]["action"]??"")?>"
                    numberaction="<?=$options["dDAlternatives"][0]["numberaction"]??""?>"
                    eachPrice="<?=$options["dDAlternatives"][0]["eachPrice"]??""?>"
                    class="<?=$boxPositionID?>Option">
                    <option 
                        value="">
                        No <?=$options["dDAlternatives"][0]["teams"]?>
                    </option>
                <?php foreach ($options["dDAlternatives"] as $optionRow):?>
                    <option 
                        <?=($optionRow["selected"]??false)?"selected":""?> 
                        <?=($optionRow["disabled"]??false)?"disabled":""?>
                        value="<?=$optionRow["optionSelection"]?>" cost="<?=$optionRow["cost"]??"0"?>">
                        <?=$optionRow["optionSelection"]?>x <?=$optionRow["teams"]?> (<?=$optionRow["cost"]?> points)
                    </option>
                <?php endforeach ?>
                </select>
            <?php } else { ?>
                <label class="<?=($options["dDAlternatives"][0]["disabled"]??false)?"disabledLabel":""?>" >
                    <input 
                        <?=($options["dDAlternatives"][0]["selected"]??false)?"checked":""?> 
                        <?=($options["dDAlternatives"][0]["disabled"]??false)?"disabled":""?>
                        type="checkbox" 
                        id="<?=$boxPositionID?>box-Op<?=$optionNr?>" 
                        name="<?=$boxPositionID?>Op<?=$optionNr?>" 
                        class="<?=$boxPositionID?>Option" 
                        value="<?=$options["dDAlternatives"][0]["optionSelection"]?>"
                        currentCost="<?=$options["dDAlternatives"][0]["currentCost"]??"0"?>"
                        removeTeam="<?=strtoupper($options["dDAlternatives"][0]["removeTeam"]??"")?>"
                        addTeams="<?=strtoupper($options["dDAlternatives"][0]["teams"]??"")?>"
                        action="<?=strtoupper($options["dDAlternatives"][0]["action"]??"")?>"
                        numberaction="<?=strtoupper($options["dDAlternatives"][0]["numberaction"]??"")?>"
                        cost="<?=$options["dDAlternatives"][0]["cost"]??"0"?>"
                        eachPrice="<?=$options["dDAlternatives"][0]["eachPrice"]??""?>">
                    <?=$options["description"]?> (<?=$options["dDAlternatives"][0]["cost"]??"0"?> points)
                </label>
            <?php } ?>
        <?php endforeach?>
        </select>
        </div>
    <?php endif;
    $html = ob_get_clean();

    return $html;
}

function boxformCardPrintHTML($platoonInBox) {
    ob_start();
    if (!empty($platoonInBox["formCards"])): ?>
        <div class="optionBox">
        <button type="button" class="smallCard-btn smallCard" data-cards="<?=htmlspecialchars(json_encode(array_column($platoonInBox["formCards"],"code")??[]))?>"><img src="img/cardSmall.svg"></button>
        <?php foreach ($platoonInBox["formCards"] as $cardNr => $card):
            if (isset($card["card"])): ?>
            <card value="<?=$card["code"]?>" currentCost="<?=$card["cost"]??"0"?>" cost="<?=$card["cost"]??"0"?>" priceFactor="<?=$card["priceFactor"]??"0"?>">
                <?=$card["card"]?> <?=!empty($card["cost"])?"{$card["cost"]} Points: ":""?>
            </card>
            <?php endif ?>
        <?php endforeach?>
        </div>
    <?php endif;
    $html = ob_get_clean();

    return $html;
}

function boxPlatoonCardPrintHTML($platoonInBox,$boxPositionID) {
    ob_start();
    if (!empty($platoonInBox["platoonCards"])):?>
        <div class="optionBox">
        <button type="button" class="smallCard-btn smallCard" data-cards="<?=htmlspecialchars(json_encode(array_column($platoonInBox["platoonCards"],"code")??[]))?>"><img src="img/cardSmall.svg"></button>
        <?php foreach ($platoonInBox["platoonCards"] as $cardNr => $card):
            if (isset($card["options"])): ?>
            <span class="<?=($card["disabled"]&&$card["formcard"]??false)?"hidden":""?>">
                <?=$card["card"]?>
                <select 
                    name="<?=$boxPositionID?>Card<?=$cardNr?>" 
                    id="<?=$boxPositionID?>box-Card<?=$cardNr?>" 
                    class="<?=$boxPositionID?>Option"
                    currentCost="<?=$card["currentCost"]??"0"?>"
                    prerequisite="<?=$card["prerequisite"]?>"
                    <?=$card["disabled"]?"disabled":""?>>
                    <option value="">
                        No <?=$card["card"]?>
                    </option>
                <?php foreach ($card["options"] as $optionNr => $optionRow): ?>
                    <option
                        <?=($optionRow["selected"]??false)?"selected":""?> 
                        value="<?=$card["code"]?><?=$optionNr?>" cost="<?=$optionRow["cost"]?>">
                            <?=$optionRow["value"]?>x <?=$optionRow["description"]?> (<?=$optionRow["cost"]?> points)
                    </option>
                <?php endforeach ?>
                </select>
            </span>

           <?php elseif (isset($card["card"])): ?>
            <label class="<?=(($card["disabled"]&&$card["formcard"])??false)?"hidden":""?>">
                <input 
                    type="checkbox" 
                    <?=($card["formcard"]??false)?"formcard":""?>
                    <?=($card["selected"]??false)?"checked":""?> 
                    name="<?=$boxPositionID?>Card<?=$cardNr?>" 
                    id="<?=$boxPositionID?>box-Card<?=$cardNr?>" 
                    currentCost="<?=$card["currentCost"]??"0"?>"
                    cost="<?=$card["cost"]?>"
                    pricePerTeam="<?=$card["pricePerTeam"]?>"
                    prerequisite="<?=$card["prerequisite"]?>"
                    <?=$card["disabled"]?"disabled":""?>
                    value="<?=$card["code"]?>"><span><span name="cost"><?=$card["thisCost"]?></span> points: <?=$card["card"]?></span> 
            </label>
            <?php endif  ?>
        <?php endforeach?>
        </select>
        </div>
    <?php endif;
    $html = ob_get_clean();

    return $html;
}

function boxUnitCardPrintHTML($platoonInBox,$boxPositionID) {
    ob_start();
    if (!empty($platoonInBox["uCard"])):?>
        <div class="optionBox">
        <button type="button" class="smallCard-btn smallCard" data-cards="<?=htmlspecialchars(json_encode(array_column($platoonInBox["uCard"],"code")??[]))?>"><img src="img/cardSmall.svg"></button>
        <?php foreach ($platoonInBox["uCard"] as $cardNr => $card):
            if (isset($card["card"])): ?>
            <label>
                <input 
                    type="checkbox" 
                    <?=($card["selected"]??false)?"checked":""?> 
                    name="<?=$boxPositionID?>uCd<?=$cardNr?>" 
                    id="<?=$boxPositionID?>box-CarduCd<?=$cardNr?>" 
                    currentCost="<?=$card["currentCost"]??"0"?>"
                    cost="<?=$card["cost"]?>"
                    pricePerTeam="<?=$card["pricePerTeam"]?>"
                    value="<?=$card["code"]?>"><span><span name="cost"><?=$card["thisCost"]?></span> points: <?=$card["card"]?></span> 
            </label>
            <?php endif  ?>
        <?php endforeach?>
        </select>
        </div>
    <?php endif;
    $html = ob_get_clean();

    return $html;
}

function boxPrintHTML($platoonInBox,$boxPositionID) {
    ob_start();
    if (!empty($platoonInBox["uCard"])):?>
        <div class="optionBox">
        <div class="smallCard"><img src="img/cardSmall.svg"></div>
        <?php foreach ($platoonInBox["uCard"] as $cardNr => $card):
            if (isset($card["card"])): ?>
            <label>
                <input 
                    type="checkbox" 
                    <?=($card["selected"]??false)?"checked":""?> 
                    name="<?=$boxPositionID?>uCd<?=$cardNr?>" 
                    id="<?=$boxPositionID?>box-CarduCd<?=$cardNr?>" 
                    value="<?=$card["code"]?>"><?=$card["cost"]?> points: <?=$card["card"]?>
            </label>
            <?php endif  ?>
        <?php endforeach?>
        </select>
        </div>
    <?php endif;
    $html = ob_get_clean();

    return $html;
}


function generateFormationButtonsHTML($Formations, $bookTitle, $thisNation, $currentFormation, $currentPlatoon, $currentUnit, $insignia) {
    ob_start();

    
    if (isset($Formations)&&query_exists($Formations)) {
        foreach ($Formations as $row) {
            if (isset($row["otherNation"])&&$row["otherNation"]!="") {
                $ntn = $row['otherNation'];
            } else
            {
                $ntn = $thisNation['ntn']??$thisNation??"";
            }
            if ($row["Book"] == $bookTitle) {
                ?>
            <button type='submit' id="<?=$currentFormation?>box<?=$row["code"]?>" name='<?=$currentFormation?>' value='<?=$row["code"]?>' class='platoon <?=$ntn?>'>
            <span class='platoonImageSpan'>
                <span class='topright'>
                    <div class='MSI'>
                        <div>
                            <?=$row["motivSkillHitOn"]?>
                        </div>
                    </div>
                </span>
                <?php

                $allImages = explode("|", $row["icon"], 10);
                $firstImage = $allImages[0];
                $lastImage = $allImages[count($allImages)-1];
                ?>
                <img src='img/<?=$firstImage?>.svg'>
                <?php if ($lastImage!=$firstImage) :?>
                    <img src='img/<?=$lastImage?>.svg'>
                <?php endif ?>
                </span>
                <div class='title'>
                    <span class='left nation'>
                        <?= generateTitleImanges($insignia, $row["title"], $ntn, $row["insignia"]??null)?>
                    <?php if (is_numeric(strpos($row["code"],"CC"))) {
                        ?>
                        <div class="floatingImg"><img src='img/Card.svg'></div>
                        
                        <?php
                    }
                    ?>
                    </span>
                    <span>
                        <?=$row["title"]?><br><?=$row["code"]?>
                    </span>
                </div>
            </button>
        
        <?php
            }

        }

        if ($Formations instanceof mysqli_result) {
            mysqli_data_seek($Formations ,0);
        }
    }
    $html = ob_get_clean();
    return $html;
}