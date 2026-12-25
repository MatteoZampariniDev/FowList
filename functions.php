<?php
function printPlatoonStats($platoonSoftStatRow,$configItems,$weapons,$options) {
    $smaller = ($platoonSoftStatRow["TACTICAL"]=="UNLIMITED")?" style='font-size: x-small;' ":"";
    ob_start();
    if (!empty($platoonSoftStatRow)): 


        foreach ($configItems as $config) {
            if ($config["platoon"]==$platoonSoftStatRow["code"]) {
                $platoonSoftStatRow["config"][]=$config;
                $explodedTeams = explode("|", $config["teams"]);
                foreach ($explodedTeams as $team) {
                    $platoonSoftStatRow["weapons"]=array_merge($platoonSoftStatRow["weapons"]??[],$weapons[$team]??[]);
                }
            }
        }

        foreach ($options as $platoon => $optionsRow) {
            if ($platoon==$platoonSoftStatRow["code"]) {
                foreach ($optionsRow as $platoonOpt => $value) {
                    $platoonSoftStatRow["option"][]=$value;
                    $platoonSoftStatRow["weapons"]=array_merge($platoonSoftStatRow["weapons"]??[],$weapons[$value["teams"]]??[]);
                }
            }
        }

        if (empty($platoonSoftStatRow["config"])) {
            $explodedTeams = explode("|", $platoonSoftStatRow["teams"]);
            foreach ($explodedTeams as $team) {
                $platoonSoftStatRow["weapons"]=array_merge($platoonSoftStatRow["weapons"]??[],$weapons[$team]??[]);
            }
        }

    ?>
    <tr>
        <td class='statsrow'>
            <span class='left'><b><?=$platoonSoftStatRow["title"]?></b> <i><?=$platoonSoftStatRow["code"]?></i></span>
            <br>
            <span class='left'><?=$platoonSoftStatRow["Keywords"]?></span>
            <br>
            <?php foreach (explode("|",$platoonSoftStatRow["image"]) as $image): ?>
                <img src="img/<?=$image?>.svg">
            <?php endforeach ?>
            <table class="movementTable">
                <tr>        
                    <th>TACT.</th>
                    <th>TERR. DASH</th>
                    <th>CROSS C. DASH</th>
                    <th>ROAD DASH</th>
                    <th>CROSS</th>
                </tr>
                <tr>
                    <td>
                        <b <?=$smaller?>><?=$platoonSoftStatRow["TACTICAL"]?></b>
                    </td>
                    <td>
                        <b <?=$smaller?>><?=$platoonSoftStatRow["TERRAIN_DASH"]?></b>
                    </td>                    
                    <td>
                        <b <?=$smaller?>><?=$platoonSoftStatRow["CROSS_COUNTRY_DASH"]?></b>
                    </td>
                    <td>
                        <b <?=$smaller?>><?=$platoonSoftStatRow["ROAD_DASH"]?></b>
                    </td>
                    <td>
                        <b <?=$smaller?>><?=$platoonSoftStatRow["CROSScheck"]?></b>
                    </td>
                </tr>
            </table>

            <ul>
            <?php foreach ($platoonSoftStatRow["config"]??[] as $config): ?>
                <li>
                    <span class="config">
                        <?=str_replace("\n","<br>",$config["configuration"])?>
                    </span>
                    <i>(<?=$config["cost"]?><?=$config["dynamicPoints"]?"/dynamic: " . $config["dynamicPoints"]:""?> points) </i>
                </li>
            <?php endforeach ?>
            </ul>
            <ul>
            <?php foreach ($platoonSoftStatRow["option"]??[] as $option): ?>
                <li>
                    <span class="config">
                        <?=str_replace("\n","<br>",$option["description"])?>
                    </span>

                </li>
            <?php endforeach ?>
            </ul>
            <table class="movementTable">
                <tr>        
                    <th>weapon.</th>
                    <th>Range</th>
                    <th>h. ROF</th>
                    <th>m. ROF</th>
                    <th>AT</th>
                    <th>FP</th>
                    <th>Note</th>
                </tr>
            <?php foreach ($platoonSoftStatRow["weapons"] as $weapon): ?>

                <tr>
                    <td>
                        <b <?=$smaller?>><?=$weapon["weapon"]?></b>
                    </td>
                    <td>
                        <b <?=$smaller?>><?=$weapon["ranges"]?></b>
                    </td>                    
                    <td>
                        <b <?=$smaller?>><?=$weapon["haltedROF"]?></b>
                    </td>
                    <td>
                        <b <?=$smaller?>><?=$weapon["movingROF"]?></b>
                    </td>
                    <td>
                        <b <?=$smaller?>><?=$weapon["antiTank"]?></b>
                    </td>
                    <td>
                        <b <?=$smaller?>><?=$weapon["firePower"]?></b>
                    </td>
                    <td>
                        <b <?=$smaller?>><?=$weapon["notes"]?></b>
                    </td>
            <?php endforeach ?>
            </tr>
            </table>
        </td>
        <td class='statsrow'>
            <?=motivationBox(processPlatoonAttribute("motivation", [], $platoonSoftStatRow, []))?>
            <?=motivationBox(processPlatoonAttribute("skill", [], $platoonSoftStatRow, []))?>
            <?=motivationBox($platoonSoftStatRow["IS_HIT_ON"])?>
            <?=saveBox($platoonSoftStatRow["ARMOUR_SAVE"],"")?>
        </td>
    </tr>
    <?php endif;
    $html = ob_get_clean();
    return $html;
}
function if_mysqli_reset($qurey) {
    if ($qurey instanceof mysqli_result) {
        mysqli_data_seek($qurey ,0);
    }
}

function query_exists($query) {
    return (is_array($query)&&count($query) > 0)||
            ($query instanceof mysqli_result)&&$query -> num_rows > 0;
}

function fetchData($conn, $query, $sessionKey, $sql) {
    if (!isset($_SESSION[$sessionKey])||count($_SESSION[$sessionKey]) < 2) {
        $result = $conn->query($sql);
        $data = [];
        foreach ($result as $value) {
            $data[] = $value;
        }
        $result->free();
        $_SESSION[$sessionKey] = $data;
    } else {
        $data = $_SESSION[$sessionKey];
    }
    return $data;
}

function fetchDataAjax($conn, $sql) {
        $result = $conn->query($sql);
        $data = [];
        foreach ($result as $value) {
            $data[] = $value;
        }
        $result->free();
    return $data;
}

function parseUrlQuery() {
    $parts = parse_url($_SERVER['REQUEST_URI']);
    $query = [];
    if (isset($parts['query'])) {
        parse_str($parts['query'], $query);
    }
    return $query;
}


function createBoxArray($inputArray) {
    $boxNrs = [];
    $boxTypes =[];
    foreach ($inputArray as $value) {
        $boxNrs[$value["box_nr"]][] =$value;
        $boxTypes[$value["box_nr"]]["box_type"] = isset($boxTypes[$value["box_nr"]]["box_type"])?$boxTypes[$value["box_nr"]]["box_type"]:$value["box_type"];
        if ($value["box_nr"] == 1 || $value["box_nr"] =="1") {
            $boxTypes[$value["box_nr"]]["box_type"] = "Headquarters";
        } 
    }
    return [$boxNrs,$boxTypes];
}

function generateBookBoxes($Books,$query,$name = "Book") {
    ob_start();

    if (!empty($Books)) { ?>

        <div class="grid">
        <?php
        foreach ($Books as $row) { 
            if  (($row["Nation"] == $query['ntn'])&&($row["period"] == $query['pd'])||($row["alliedBook"]??false)) { ?>
                <div class='box'>
                    <div class='platoon'>
                        <button 
                            type='submit' 
                            name='<?=$name?>' 
                            class='<?=$row["Nation"]?> initial'
                            value='<?=$row["code"]?>'>
                            <span class='nation'>
                                <img src='img/<?=is_numeric(strpos($row["Book"],"Waffen-SS"))? "shuts" : $row["Nation"] ?>.svg'>
                            </span>
                            <br>
                            <?=$row["Book"]?>
                        </button> 
                    </div>
                </div>
            <?php
                }
            }
            ?>
        </div>

    <?php
    $html = ob_get_clean();

    return $html;
    } else {
        ob_end_clean();
        return "";
    }

}

function sectionHeader($formation,$insignia) {
    ob_start();
    ?>

    <button type="button" class="collapsible <?=$formation["thisNation"]??""?>">
        <h3>
            <div class='left'>
             <?php if ((!empty($formation["formCard"]["title"])||(is_numeric(strpos($formation["formationCode"]??"","C"))))) :?>
                <img class='card' src='img/Card.svg'>
                <?php endif ?>
            <?=generateTitleImanges($insignia, ($formation["formCard"]["title"]??"") . ($formation["formationTitle"]??"No Formation Selected"), $formation["thisNation"]) ?> 
             </div>
             <b><?=isset($formation["formCard"])&&!empty($formation["formCard"]["title"])&&$formation["formationTitle"] !=$formation["formCard"]["title"]?trim($formation["formCard"]["title"]).": ":""?><?=$formation["formationTitle"]??""?></b>
        </h3>
        <div class="Points">
            <div>
            <?=$formation["formCost"]?> Point<?=$formation["formCost"]>1?"s":""?>
            </div>
        </div>
    </button>
    <?php
        $html = ob_get_clean();

        return $html;
}



function dropdown($source,$valueindex,$collumnvalue,$collumnText,$globalVar,$condition1enable,$condition1_1,$condition1_2,$condition2enable,$condition2_1,$condition2_2,$query){
    $output ="";
    if (isset($source)&&query_exists($source)) {
        $output .= "
        <select name='" . $globalVar . "' id='" . $globalVar . "' onchange='if(this.value != 0) { this.form.submit(); }'>
            <option value='' selected disabled hidden>Choose here</option>";
        // output data of each row
        foreach ($source as $row) {
            if  ((isset($row[$condition1_1])&&($row[$condition1_1] == $condition1_2)||!$condition1enable)&&
                     (isset($row[$condition2_1])&&($row[$condition2_1] == $condition2_2)||!$condition2enable)) { 
                $output .=  "
            <option " . (isset($query[$globalVar])&&($row[$collumnvalue] === $query[$globalVar]) ? "selected='selected' ": "") . "value='{$row[$collumnvalue]}'>{$row[$collumnText]}</option>";
            }

        }
        if_mysqli_reset($source);
        $output .=  "
        </select>";
    } 
    return $output;
}

function generateListFrameHTML($inputName, $optionsArray, $type = "list", $onChange = true, $displayText = "Choose here") {
    $output = "";

    if (count($optionsArray) > 0) {
        $output .= "<div id='{$inputName}Frame' class='list-frame' role='radiogroup' aria-label='{$displayText}'>\n";
        foreach ($optionsArray as $option) {
            $value = htmlspecialchars($option["value"], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false); // event values arrive already encoded
            $id = $inputName . "_" . $value;
            $checked = (isset($option["selected"]) && $option["selected"] == 1) ? "checked" : "";
            $nation = htmlspecialchars((string)($option["nation"] ?? ""), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $period = htmlspecialchars((string)($option["period"] ?? ""), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $event = htmlspecialchars((string)($option["event"] ?? ""), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $description = htmlspecialchars((string)($option["description"] ?? ""), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $images = "";
            if ("list" == $type) {
                $images = "
                    <img class='period insignia' src='img/{$period}.svg' alt=''>
                <img class='insignia' src='img/{$nation}.svg' alt=''>
                ";
            }

            $output .= "
            <label for='{$id}' class='{$type}-item' data-nation='{$nation}' data-period='{$period}' data-event='{$event}'>

                <input type='radio' name='{$inputName}' id='{$id}' value='{$value}' {$checked}>
                            {$images}
                <span class='list-text'>{$description}</span>
                <span class='event-text'>{$event}</span>
            </label>\n";
        }
        $output .= "</div>\n";
    } else {
        $output .= "<div id='{$inputName}Frame' class='list-frame empty'>0 results</div>\n";
    }

    return $output;
}

function generateDroppdownHTML($selectName, $selectID, $optionsArray, $onChange = true, $displayText = "Choose here", $firstOptionHidden = true) {
    $output =""; 


    if (!empty($optionsArray)) {

        $output .= "<select name='" . $selectName . "' id='" . $selectID . (($onChange)?"' onchange=' this.form.submit();":"'")."'>
            <option value='' selected" . ($firstOptionHidden? "disabled hidden":"") . ">{$displayText}</option>\n";
        foreach ($optionsArray as $option) {

            $output .=  "<option " . ((isset($option["selected"])&&$option["selected"]==1) ? "selected='selected' ": "") . "value='{$option["value"]}'>{$option["description"]}</option>\n";
        }
        $output .=  "</select>\n";
    } else {
        $output .=  "0 results\n";
    }
    return $output;
}

function addCardPlatoonToSection($cardPlatoon,&$Formation_DB,&$formationSpecificPlatoonConfig,$formationNr,$query,$conn,$location) {
         
    if (isset($cardPlatoon)&&query_exists($cardPlatoon)) {
        $limitedUsedInBox = 0;
        foreach ($cardPlatoon as $value) {
            $limitedUsed = false;
            $replacePlatoonInBox = false;
            $foundit = false;
            $cardPrerequisiteEval = false;
            switch ($location) {
                case 'formation':
                    $usedEval = isset($query["F{$formationNr}-{$value["box_nr"]}"])&&$query["F{$formationNr}-{$value["box_nr"]}"]==$value["platoon"];
                    break;
                case 'support':
                    $usedEval = isset($query["Sup-{$value["box_nr"]}"])&&$query["Sup-{$value["box_nr"]}"]==$value["platoon"];
                    break;

                default:
                    
                    break;
            }

            
            if (!empty($value["prerequisite"])) {
                $explodedPreReq = explode("|",$value["prerequisite"]);
                foreach ($explodedPreReq as $preReqKey => $eachPrerequisites) {
                    if (isset($query[$formationNr . "-Card"])&&$query[$formationNr . "-Card"] ==$eachPrerequisites) {
                        $cardPrerequisiteEval = true;
                    }
                    if ($eachPrerequisites== "Replace") {
                        $replacePlatoonInBox = $explodedPreReq[$preReqKey+1];
                    }
                }
            } else {
                $cardPrerequisiteEval = true;
            }
            if (!empty($value["prerequisite"])&&$value["prerequisite"]=="Limited"||$value["prerequisite"]=="Warrior") {
                
                $cardPrerequisiteEval = true;
                if ($usedEval&&$limitedUsedInBox==0) {
                    $limitedUsedInBox = $value["box_nr"];
                }
                if ($limitedUsedInBox!=$value["box_nr"]&&$limitedUsedInBox!=0) {
                    $limitedUsed = true;
                }
            }
            foreach ($Formation_DB as $key => $value2) {
                if ((($value["platoon"] == $value2["platoon"])&&($value["box_nr"] == $value2["box_nr"]&&$cardPrerequisiteEval)||($cardPrerequisiteEval&&$value2["platoon"]==$replacePlatoonInBox&&($value["box_nr"] == $value2["box_nr"])))) {
                    if (isset($value2["BlackBox"])&&$value2["BlackBox"]==1) {
                        $value["BlackBox"] =1;
                    }
                    $Formation_DB[$key] = $value;
                    $foundit = true;
                }
            }

            if (!$foundit&&$cardPrerequisiteEval&&!$limitedUsed) {
                
                $attributeList = [];
                foreach ($value as $attributeName => $attributes) {
                    if ($attributeName=="box_type"&&$value["box_nr"]=="1") {
                        $attributeList[$attributeName] = "Headquarters";
                    } else {
                        $attributeList[$attributeName] = $attributes;
                    }
                }
                $thisImage = $conn->query(
                    "SELECT  image
                    FROM    platoonImages
                    WHERE code = '" . $value["platoon"] . "'
                    ");
                $tempImgArray = $thisImage->fetch_assoc();

                $attributeList["image"] = is_array($tempImgArray)?implode("|",$tempImgArray):$tempImgArray;

                $Formation_DB[] = $attributeList;               
            }
            $formationLookup1 ="";
            $cardPlatoonConfig= $conn->query(
                "SELECT  *
                FROM    platoonConfigDB
                WHERE platoon = '" . $value["platoon"] . "'
                ORDER BY cost DESC");
            foreach ($cardPlatoonConfig as $key1 => $value1) {
                if (($value['platoon'] == $value1['platoon'])&&(($formationLookup1=="")||($formationLookup1==$value1["formation"]))) {
                    $formationSpecificPlatoonConfig[$value1["shortID"]] = $value1;
                    $formationLookup1 = $value1["formation"];
                }
            }
            if_mysqli_reset($cardPlatoonConfig);
        }
        if_mysqli_reset($cardPlatoon );
        array_multisort(array_column($Formation_DB,"box_nr"), SORT_ASC, SORT_NUMERIC,$Formation_DB);
    }
}





function cardNoteParse($card,$title = true) {

    $cardStats = [];
    $cardStats["title"]= $card["card"];
    $useStatRowInput = !empty($card["statsModifier"])?$card["statsModifier"]:(!empty($card["unitModifier"])?$card["unitModifier"]:"");

    $replace = [
        [": ",  "MOTIVATION",   "SKILL",    "IS HIT ON",    "SAVE", "ARMOUR",   "TACTICAL", "CROSS|\n", "\n|",  "|:EOS:",   "COUNTRY",  "Weapon|",   "WEAPON|"],
        [":",   ":MOTIVATION",  ":SKILL",   ":IS HIT ON",   ":SAVE",":ARMOUR",  ":TACTICAL","CROSS:",   "\n",   ":EOS:",    "C.",       "\n:Weapon|","\n:WEAPON|"]
    ];
    $useStatRow = str_replace($replace[0],$replace[1],(empty($useStatRowInput)?"":$useStatRowInput. ":EOS:"));
    $statsExplode = !empty($useStatRow)?explode(":",$useStatRow. ":EOS:"):[];
    foreach ($statsExplode as $key => $value) {
        if (str_replace(["MOTIVATION"],"",$value)!=$value) {
            $explodedMotivation = explode("/", $statsExplode[$key+1]);
            foreach ($explodedMotivation as $rowNr =>  $explodedValue) {
                if (!empty($explodedValue)) {
                    $cardStats["motivation{$rowNr}"] = motivationBox(trim(str_replace("!","|",str_replace("|","",$explodedValue))??"","\n\r\t"));
                }
                
            }

        }
        if (str_replace(["SKILL"],"",$value)!=$value) {
            $explodedSkill = explode("/", $statsExplode[$key+1]);
            $explodedSkill = array_unique($explodedSkill);
            foreach ($explodedSkill as $rowNr =>  $explodedValue) {
                $cardStats["skill{$rowNr}"] = motivationBox(trim(str_replace("|","",$explodedValue)??"","\n\r\t"));
            }
        }
        if (str_replace("IS HIT ON","",$value)!=$value) {
            $cardStats["isHitOn"] ??=  motivationBox(trim(str_replace("|","",$statsExplode[$key+1])??"","\n\r\t"));
        }
        if (str_replace(["SAVE","ARMOUR"],"",$value)!=$value) {
            $cardStats["save"] ??= saveBox(trim(str_replace("|","",$statsExplode[$key+1])??"","\n\r\t"));
        }
        if (str_replace(["TACTICAL"],"",$value)!=$value) {
            $cardStats["TACTICAL"] ??=  generateHtmlGrid("{$value}\n{$statsExplode[$key+1]}"??"");
        }
        if (str_replace(["Weapon|"],"",$value)!=$value) {
            $cardStats["Weapon"] ??=  generateHtmlGrid("{$value}\n{$statsExplode[$key+1]}"??"");
        }
    }
    $notesExploded  =explode("\n",str_replace(["\t","||","|\n","|MOTIVATION","|SKILL","|IS HIT ON","for:","follows:","below:","teams:"],
                                                                ["|","|","\n","\nMOTIVATION","\nSKILL","\nIS HIT ON","for:\n\n","follows:\n","below:\n","teams:\n"  ],str_replace($useStatRowInput,"",$card["notes"])));
    $notesTable = "";
    foreach ($notesExploded as $key => &$value) {
        if (str_replace(["|"],"",$value)!=$value) {
            $notesTable .= "{$value}\n";
            $value ="";
        }
    }
    foreach ($notesExploded as $key => &$value) {
        if ($value ==""&&!empty($notesTable)) {
            $value = generateHtmlGrid($notesTable);
            $notesTable ="";
        } elseif ($value =="") {
            unset($value);
        } else {
            $value = $value . "<br>";
        }
    }
    $cardStats["notes"]= implode("\n",$notesExploded) ."\n" . ($cardStats["TACTICAL"]??"")."\n" . ($cardStats["Weapon"]??"");

    unset($cardStats["TACTICAL"]);
    unset($cardStats["Weapon"]);

    foreach ($card as $key => $value) {
        if (is_numeric(strpos($key,"points"))) {
            $cardStats[$key] = $value;
        }
    }

    generateDynamicGrid($cardStats,$title);

}

function generateCardArrays($formationCards, $thisBoxType, &$formationCard, $unitCards, $currentUnit, &$unitCard, $platoonCards, $currentPlatoon, &$platoonCard) {
    if (!($formationCards instanceof mysqli_result)&&count($formationCards) > 0||($formationCards instanceof mysqli_result)&&$formationCards -> num_rows > 0) {
        foreach($formationCards as $key4 =>  $row4) {
            if  (($row4["platoonTypes"] == $thisBoxType)) { 
                $formationCard[$key4] =$row4;
            } elseif ($row4["platoonTypes"] == "" || $row4["platoonTypes"] == "All") {
                $formationCard[$key4] =$row4;
            } elseif ($row4["platoonTypes"] == "Formation") {
                $formationCard[$key4] =$row4;
            }
        }
    }
    if_mysqli_reset($formationCards);

    if (isset($unitCards)&&query_exists($unitCards)) {
        foreach ($unitCards as $key4 =>  $row4) {
            if ($row4["unit"] == $currentUnit) {
                $unitCard[$key4] = $row4;
            }
        }
    }
    if_mysqli_reset($unitCards);
    if (isset($platoonCards)&&query_exists($platoonCards)) {
        foreach ($platoonCards as $key4 => $row4) {
            if ($row4["platoon"] == $currentPlatoon&&($row4["platoonTypes"]==$thisBoxType||$row4["platoonTypes"]==""||$row4["platoonTypes"]=="Platoon")) {
                $platoonCard[$key4] = $row4;
            }
        }    
    }
    if_mysqli_reset($platoonCards);
    
// ----------- if it has cards, print the heading 
    return  "";
}

function processFormationCards($formationNr, $formationCards, &$query, $currentFormation, &$formationCost, &$boxesPlatoonsData) {
    $formationHaveCards = FALSE;
    $cardText = "";
    $HTML = "";
    $usedCards = "";
    $cmdCardTitleOfEntireFormation ="";
    if (isset($formationCards)&&query_exists($formationCards)) {
        $currentCardIsAvailable = false;
        foreach ($formationCards as $row5) {
            if ($query[$currentFormation] == $row5["formation"]&&isset($query[$formationNr . "-Card"])&&$query[$formationNr . "-Card"]==$row5["code"]) {
                $currentCardIsAvailable = true;
            }
        }
        if (!$currentCardIsAvailable) {
            $query[$formationNr . "-Card"] ="";
        }
        if_mysqli_reset($formationCards);
        foreach ($formationCards as $row5) {
            
            if ($row5['formation'] == $query[$currentFormation] && !$formationHaveCards) {
                $HTML .= "<div> <img src='img/cardSmall.svg'> Select a card for this formation:
                <select name='{$formationNr}-Card' class='{$formationNr}Card' onchange=' this.form.submit(); '>
                    <option value=''>No card selected</option>";
                $formationHaveCards = true;
                

            }
            $selected = "";
            $cardValue = $row5["code"];
            $row5["value"] =$row5["code"];
            $useTitle = empty($row5["title"])?$row5['card']:$row5["title"];
            $row5["description"] =$useTitle;
            if ((!empty($query[$formationNr . "-Card"])&&($row5["code"] === $query[$formationNr . "-Card"]))|| 
                (empty($query[$formationNr . "-Card"])&&!empty($query[$currentFormation])&&
                $query[$currentFormation] == $row5["formation"]&&
                is_numeric(strpos($query[$currentFormation],"C"))&&
                $row5["card"] == $boxesPlatoonsData["formationTitle"])) {
                $selected = "selected";
                $row5["selected"]= true;
                $cmdCardTitleOfEntireFormation = $row5['title']; // Set the card title
                $query[$formationNr . "-Card"] =$row5["code"];
                $boxesPlatoonsData["formCard"] =$row5;


            }
            
            if ($row5["platoonTypes"] == "Headquarters" && $row5["title"] !== "" && (!is_numeric(strpos($usedCards,$row5["title"])))) {

                $row5["description"] ="Platoon specific cost, {$useTitle}";
                $boxesPlatoonsData["formationCard"][$useTitle] = $row5;
                
            } elseif ($row5["platoonTypes"] == "" || $row5["platoonTypes"] == "All") {

                $row5["description"] =(($row5['cost']==0)?"Platoon specific cost, ":"{$row5['cost']} points per platoon: " ) . $useTitle;
                $boxesPlatoonsData["formationCard"][$useTitle] = $row5;
            } elseif ($row5["platoonTypes"] == "Formation") {

                $row5["description"] =(($row5['cost']==0)?"Platoon specific cost, ":"{$row5['cost']} points for formation: ") . $useTitle;

                $boxesPlatoonsData["formationCard"][$useTitle] = $row5;
                $boxesPlatoonsData["formCost"] += ($selected !== "") ? $row5["cost"] : 0;
            }
        }
        if_mysqli_reset($formationCards);

        if ($formationHaveCards) {
            $HTML .= "
                </select>
                <br>{$cardText}
            </div>";
        }
    }
    $HTML .= "<br>";
    return [$HTML, $cmdCardTitleOfEntireFormation]; // Return as a single string
} 



function actualSectionsEval($platoonConfigRow, &$boxSections) {
    $boxSections["total"] = 0;
    $boxSections["sections"] ="";
    $boxSections["teams"] = $platoonConfigRow["teams"];
    // Modify the boxSections variable by reference
    if (isset($platoonConfigRow["actualSections"])) {
        foreach (explode("|", $platoonConfigRow["actualSections"], 15) as $key1 => $boxSection) {
            $parts = explode("x", $boxSection, 15);
            if (count($parts) > 1) {
                $numbersOfTeams = (int)round((float)str_replace(',', '.', $parts[0])*intval($parts[1])); // 1,5x2 is 3 teams
            } else {
                $numbersOfTeams = $boxSection;
            }
            $boxSections["total"] += (int)$numbersOfTeams;
            $boxSections["sections"] .= (($boxSections["sections"]=="")?"":"|") . $numbersOfTeams;
        }
    }
    $boxSections["nrOfTeams"] = array_sum(array_map('intval', explode("|",$boxSections["sections"])));

}



function addConfigToBoxPlatoon($platoonConfig, &$boxesPlatoonsData,&$query,$currentBoxInFormation) {
    $thisPlatoonConfig = [];
    $thisPlatoonConfigShortCodes ="";
    if (isset($platoonConfig)&&query_exists($platoonConfig)) {
        foreach ($platoonConfig as $ConfigRowValue) {
            if ($ConfigRowValue["platoon"] === $boxesPlatoonsData["platoon"]) {
                $thisPlatoonConfig[] = $ConfigRowValue;
                $thisPlatoonConfigShortCodes .="|".$ConfigRowValue["shortID"];

            }
        }
    }

    if (!isset($query[$currentBoxInFormation . "c"])||(!is_numeric(strpos($query[$currentBoxInFormation . "c"],$boxesPlatoonsData["platoon"]))&&!isset($boxesPlatoonsData["configChange"])||(!is_numeric(strpos($thisPlatoonConfigShortCodes, $query[$currentBoxInFormation . "c"]))))) {
        unset($query[$currentBoxInFormation . "c"]);
        $boxesPlatoonsData["config"]["autoset"]=true;
    } else {
        $boxesPlatoonsData["config"][$query[$currentBoxInFormation . "c"]]["selected"] = true;
    }
    if (isset($platoonConfig)&&query_exists($platoonConfig)) {
        $teamsinSelectedConfig ="";
        foreach ($thisPlatoonConfig as $ConfigRowValue) {
            if (strtoupper($ConfigRowValue["platoon"]) === strtoupper($boxesPlatoonsData["platoon"])) {
                $teamsinSelectedConfig = explode("|",strtoupper($ConfigRowValue["teams"]));
                $numberOfTeams = explode("|",$ConfigRowValue["actualSections"]);

                foreach ($numberOfTeams as $teamNr => $teamValue) {
                    $eachNumberOfTeams = explode("x",$teamValue);
                    if (count($eachNumberOfTeams) > 1) {
                        $numberOfTeams[$teamNr] = (int)round((float)str_replace(',', '.', $eachNumberOfTeams[0])*intval($eachNumberOfTeams[1]));
                    } else {
                        $numberOfTeams[$teamNr] = intval($teamValue);
                    }
                }
                foreach ($teamsinSelectedConfig as $key => $teamValue) {
                    $boxesPlatoonsData["config"][$ConfigRowValue["shortID"]]["teamsInSelectedConfig"][$teamValue] = intval($boxesPlatoonsData["config"][$ConfigRowValue["shortID"]]["teamsInSelectedConfig"][$teamValue]??0) + $numberOfTeams[$key];
                }
                if (isset($query["dPs"])&&($query["dPs"]=="true")&&(!empty($ConfigRowValue["dynamicPoints"]))) {
                    $ConfigRowValue["cost"] = $ConfigRowValue["dynamicPoints"];
                } 
                if ($boxesPlatoonsData["config"]["autoset"]??false) {
                    $boxesPlatoonsData["config"][$ConfigRowValue["shortID"]]["selected"] = true;
                    $query[$currentBoxInFormation . "c"] =$ConfigRowValue["shortID"];
                    unset($boxesPlatoonsData["config"]["autoset"]);
                }
                if ($boxesPlatoonsData["config"][$ConfigRowValue["shortID"]]["selected"]??false) {
                    $boxesPlatoonsData["platoonCost"] = $boxesPlatoonsData["platoonCost"]??0 + $ConfigRowValue["cost"];
                    actualSectionsEval($ConfigRowValue, $boxesPlatoonsData["boxSections"]);
                    $query[$currentBoxInFormation . "c"] =$ConfigRowValue["shortID"];
                    $boxesPlatoonsData["configCost"] = $boxesPlatoonsData["configCost"]??0 + $ConfigRowValue["cost"];
                    $boxesPlatoonsData["teamsInSelectedConfig"] = $boxesPlatoonsData["config"][$ConfigRowValue["shortID"]]["teamsInSelectedConfig"];
                    $boxesPlatoonsData["box_type"] .= (!empty($ConfigRowValue["attachment"])?"|Attachment":"");
                }

                $boxesPlatoonsData["config"][$ConfigRowValue["shortID"]] = array_merge($boxesPlatoonsData["config"][$ConfigRowValue["shortID"]]??[],$ConfigRowValue);

            } 
        }
    }
}
function newAddOptionsToBoxPlatoon($platoonOptionHeaders, &$boxesPlatoonsData,&$query, $currentBoxInFormation) {
    $teamsConfigNumbers= $boxesPlatoonsData["teamsInSelectedConfig"];
    foreach ($platoonOptionHeaders as $key => $optionHeaderRow) {

        if (isset($query["dPs"])&&($query["dPs"]=="true")&&!empty($optionHeaderRow["dynamicPoints"])) {
            $optionHeaderRow["price"] = $optionHeaderRow["dynamicPoints"];
        }
        $optionHeaderRow["currentCost"] = $optionHeaderRow["price"]??0;
        if (!isset($optionHeaderRow["price"])) {
            continue;
        }
        $optionHeaderRow["cost"] = $optionHeaderRow["price"]??0;
        $removeTeam = strtoupper($optionHeaderRow["removeTeam"]??"");
        $addTeams = explode("|",strtoupper($optionHeaderRow["teams"]));
        $optionHeaderRow["disabled"] = FALSE;

        if ($optionHeaderRow["action"]=="Replace") {
            switch ($optionHeaderRow["numberaction"]) {               
                case "any or All": 
                    $optionHeaderRow["nrOfteams"] = $teamsConfigNumbers[$removeTeam]??0;
                    if ($optionHeaderRow["eachPrice"] != "") {
                        $optionHeaderRow["currentCost"] = $optionHeaderRow["price"];
                    } 
                    break;
                case "up to half": 
                    $optionHeaderRow["nrOfteams"] = floor(($teamsConfigNumbers[$removeTeam]??0)/2);

                    $optionHeaderRow["nrOfOptions"] = floor(max($teamsConfigNumbers[$removeTeam]??0, $boxesPlatoonsData["teamsInSelectedConfig"][$removeTeam]??0)/2); // an earlier replace option must not hide this one
                    if ($optionHeaderRow["eachPrice"] != "") {
                        $optionHeaderRow["currentCost"] = $optionHeaderRow["price"];
                    } 
                    break;
                case "two": 
                    $optionHeaderRow["nrOfteams"] = $teamsConfigNumbers[$removeTeam]??0;
                    if ($optionHeaderRow["eachPrice"] == "") {
                        $optionHeaderRow["currentCost"] = $optionHeaderRow["price"];
                    } 
                    break;
                case "All":
                    $optionHeaderRow["nrOfteams"] = $teamsConfigNumbers[$removeTeam]??$optionHeaderRow["nrOfteams"]??$boxesPlatoonsData["teamsInSelectedConfig"];
                    $optionHeaderRow["nrOfOptions"] = 1;
                    if ($optionHeaderRow["eachPrice"] != "") {
                        $optionHeaderRow["currentCost"] = $optionHeaderRow["price"]*$teamsConfigNumbers[$removeTeam];
                    } elseif ($optionHeaderRow["eachPrice"] == "each") {
                        $optionHeaderRow["currentCost"] = $optionHeaderRow["price"];
                    }
                    break;  
                default:
                    $optionHeaderRow["nrOfteams"] = $teamsConfigNumbers[$removeTeam]??0;
                    if ($optionHeaderRow["eachPrice"] != "") {
                        $optionHeaderRow["currentCost"] = $optionHeaderRow["price"];
                    } 
                    break;
            }
        } else {
            $optionHeaderRow["nrOfteams"] = ($optionHeaderRow["numberaction"] =="")?null:explode("|",strtoupper($optionHeaderRow["numberaction"]));
        }
        if (!isset($teamsConfigNumbers[$removeTeam])&&$optionHeaderRow["action"]=="Replace"&&$removeTeam!="") {
            $optionHeaderRow["disabled"] = true;
        }

        for ($optionSelection=1; $optionSelection <= $optionHeaderRow["nrOfOptions"]; $optionSelection++) { 
            $thisrow = $optionHeaderRow;
            $thisrow["currentCost"] = $optionHeaderRow["currentCost"]* ($optionHeaderRow["eachPrice"] != ""?$optionSelection:1);
            $thisrow["optionSelection"] = $optionSelection;
            $thisrow["cost"] = $thisrow["cost"] * ($optionHeaderRow["eachPrice"] != ""?$optionSelection:1);
            if (isset($optionHeaderRow["nrOfteams"]) && $removeTeam != "" && $optionHeaderRow["nrOfteams"] < $optionSelection && $optionHeaderRow["action"] == "Replace"&& ($optionHeaderRow["numberaction"] == "any or All"||$optionHeaderRow["numberaction"] == "up to half")) {
                 $thisrow["disabled"] = true;
            }

            if ($optionSelection == ($query[$currentBoxInFormation . "Op" . $optionHeaderRow["optionID"]]??"")) {
                if (($removeTeam == ""&&$optionHeaderRow["numberaction"]!='All')||(!empty($teamsConfigNumbers[$removeTeam]))) {

                    // "All" moves every remaining team; read the count before the loop changes it
                    $allCount = ($removeTeam!=""&&$optionHeaderRow["action"]=="Replace"&&$optionHeaderRow["numberaction"]=="All")?$teamsConfigNumbers[$removeTeam]:null;
                    foreach ($addTeams as $teamIndex => $eachAddTeams) {

                        $teamsConfigNumbers[$eachAddTeams] = 
                        ($teamsConfigNumbers[$eachAddTeams]??0)+
                        (!is_array($optionHeaderRow["nrOfteams"])||
                        isset($optionHeaderRow["nrOfteams"][$teamIndex]) && 
                        $optionHeaderRow["nrOfteams"][$teamIndex] == ""?
                        ($allCount??$optionSelection):
                        $optionHeaderRow["nrOfteams"][$teamIndex]);
                    }
                    if ($removeTeam != "") {
                        if (is_array($optionHeaderRow["nrOfteams"])) {
                            $removedTeams = intval($optionHeaderRow["nrOfteams"][$teamIndex]??0);
                        } else {
                            $removedTeams = $optionHeaderRow["action"]!="Replace"?0:($optionHeaderRow["numberaction"]=="All"?$allCount:$optionSelection);
                        }
                        $teamsConfigNumbers[$removeTeam] = max(0, ($teamsConfigNumbers[$removeTeam]??0) - $removedTeams);
                    }
                    $thisrow["selected"] = true;

                    $boxesPlatoonsData["platoonCost"] = ($boxesPlatoonsData["platoonCost"]??0) + $thisrow["currentCost"] ;
                    }
                //$boxesPlatoonsData["Options"][$optionSelection]["thisCost"] = $thisrow["currentCost"];
                      
            }

            $boxesPlatoonsData["Options"][$optionHeaderRow["optionID"]]["dDAlternatives"][]=$thisrow;
        }

        if (isset($boxesPlatoonsData["Options"][$optionHeaderRow["optionID"]]["dDAlternatives"])) { // no alternatives, no option box
            $boxesPlatoonsData["Options"][$optionHeaderRow["optionID"]]["description"] = $optionHeaderRow["description"];
        }
    }
    $boxesPlatoonsData["teamsInSelectedConfig"] =$teamsConfigNumbers;

}

function addOptionsToBoxPlatoon($platoonOptionHeaders, $platoonOptionOptions,&$boxesPlatoonsData,&$query, $currentBoxInFormation) {
    foreach ($platoonOptionOptions as $optionRowValue) {
        if ($optionRowValue["code"] === $boxesPlatoonsData["platoon"]&&isset($platoonOptionHeaders[$boxesPlatoonsData["platoon"]])){
            foreach ($platoonOptionHeaders[$boxesPlatoonsData["platoon"]] as $optionID => $headerRowValue) {
                if ($headerRowValue["code"] === $boxesPlatoonsData["platoon"]&&$optionRowValue["description"]===$headerRowValue["description"]) {
                    if (isset($query["dPs"])&&($query["dPs"]=="true")&&!empty($headerRowValue["dynamicPoints"])) {
                        $optionRowValue["price"] = $headerRowValue["dynamicPoints"]*$optionRowValue["optionSelection"];
                    }
                    $optionRowValue["cost"] = $optionRowValue["price"];
                    if ($optionRowValue["optionSelection"] === ($query[$currentBoxInFormation . "Option" . ($headerRowValue["oldNr"]??"")]??"")||$optionRowValue["optionSelection"] === ($query[$currentBoxInFormation . "Op" . $optionID]??"")) {
                        unset($query[$currentBoxInFormation . "Option" . $headerRowValue["oldNr"]]);
                        $query[$currentBoxInFormation . "Op" . $optionID] = $optionRowValue["optionSelection"];
                        $optionRowValue["selected"] =true;

                        $boxesPlatoonsData["platoonCost"] = ($boxesPlatoonsData["platoonCost"]??0) + $optionRowValue["cost"];
                        $boxesPlatoonsData["Options"][$optionID]["thisCost"] = $optionRowValue["cost"];
                        
                    }
                    $boxesPlatoonsData["Options"][$optionID]["dDAlternatives"][]=str_replace(array("(A3+)","(A4+)","(A5+)","(A6)"),"", $optionRowValue);
                    $boxesPlatoonsData["Options"][$optionID]["description"] = $headerRowValue["description"];

                }
            }
        } 
    }
}

function addFormationCardToBoxPlatoon($formationCards, &$boxesPlatoonsDataFormation, $currentBoxNr, $platoonInBox, $query, $formationNr) {
    $formationCardToggle =TRUE;
    if ($boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["selected"]??false) {

        foreach ($formationCards as $foramtionCardRow) {
            $foramtionCardRow["priceFactor"] = $foramtionCardRow["cost"] * $foramtionCardRow["pricePerTeam"]??1;
            $thisCost = $foramtionCardRow["cost"] * $boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["boxSections"]["total"] * $foramtionCardRow["pricePerTeam"];
            $thisCost = round($thisCost > 0 ? max($thisCost,1.0) : ($thisCost == 0 ? 0 : min($thisCost,-1.0)));
            // cards without a title can only be told apart by code
            $isSelectedCard = $foramtionCardRow["title"] === "" ? $foramtionCardRow["code"] === ($boxesPlatoonsDataFormation["formCard"]["code"]??null) : ($boxesPlatoonsDataFormation["formCard"]["title"]??"N/A") === $foramtionCardRow["title"];
            
            if (($isSelectedCard && ((!empty($foramtionCardRow["platoonTypes"]) && is_numeric(strpos($boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["box_type"],$foramtionCardRow["platoonTypes"]))) || 
                 ($foramtionCardRow["platoonTypes"] == "All"))) ||
                (($foramtionCardRow["platoonTypes"] == "Formation") && $isSelectedCard || 
                 ($foramtionCardRow["code"] === ($query[$formationNr . "-Card"]??"")&&empty($foramtionCardRow["platoonTypes"]) ))) {
                // -- box command card summary cost --
                if ($foramtionCardRow["pricePerTeam"] != 0) {
                    $foramtionCardRow["cost"] = $thisCost;
                }

                // -- save title to print in each box --
                if (($foramtionCardRow["pricePerTeam"] != 0) && ($foramtionCardRow["platoonTypes"] != "Formation")) {
                    $foramtionCardRow["cost"] = $thisCost;
                } 
                if ($foramtionCardRow["platoonTypes"] == "Formation") {
                    $foramtionCardRow["cost"] =0;
                }
                $boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["formCards"][] = $foramtionCardRow;
                $boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["platoonCost"] =($boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["platoonCost"]??0) + $foramtionCardRow["cost"];
            }
            
        }
    }
}



function generateDynamicGrid($data,$title=true) {
    echo '<div class="row-container">';
    if ($title) {
        echo "<div class='cell cell-title'><b>{$data["title"]}</b></div>";
    }
        

        // Optional content for the third column
        $optionalContent = '';
        $stringLength = strlen($data["notes"])<200?" style='flex-wrap: nowrap'":"";
        $stringLength = strlen($data["notes"])>400?" style='max-width:180px'":$stringLength;
        $stringLength = strlen($data["notes"])>1100?" style='max-width:90px'":$stringLength;

        foreach ($data as $key => $value) {
            if ($key != "notes"&& $key != "title"&&!empty($value)&&!is_numeric(strpos($key,'points'))) {
                $optionalContent .= !empty($value)?"<div class='optional-item'>{$value}</div>":"";
            }
        }
        // If there’s content, display it in the third column
        if ($optionalContent) {
            echo "<div class='cell cell-optional'{$stringLength}>{$optionalContent}</div>";
        }
        $optionalContent = '';
        foreach ($data as $key => $value) {
            if (is_numeric(strpos($key,'points'))) {
                $optionalContent .= !empty($value)?"<div class='optional-item'>{$value}</div>":"";
            }
        }
        if ($optionalContent) {
            echo "<div class='cell cell-optional'{$stringLength}>{$optionalContent}</div>";
        }
        echo "<div class='cell cell-notes'>{$data["notes"]}</div>";
    echo '</div>';
}

function motivationBox($platoonMotivation) {
    $motivationArray =[];
    $noCols =0;
    $textSeparatedArray=[];
    $HTML = "";
    foreach (explode("\n",$platoonMotivation) as $line) {
        if ((strrpos($line, "|") != FALSE)) {
            $columns = explode("|", $line);
        } else {
            $columns = [$line];
        }
        $noCols = max($noCols, count($columns));
        $motivationArray[] = $columns;
    }
    $rows =  count(array_column($motivationArray,0));
    $diceRolls = ["Auto","1+","2+","3+","4+","5+","6"];
    $motivationTitles = [
        "CONFIDENT",
        "FEARLESS",
        "RELUCTANT",
        "SS TIGER",
        "TRAINED",
        "VETERAN",
        "CONSCRIPT",
        "GREEN",
        "CAREFUL",
        "AGGRESSIVE",
        "RECKLESS",
        "-"
    ];

    foreach ($motivationArray as $rowKey => $motivationRow) {
        foreach ($motivationRow as $columnKey => $motivationColumn) {
            if (($rowKey == 0)) {
                foreach ($motivationTitles as $title) {
                    if (is_numeric(strrpos(strtoupper($motivationColumn),$title))) {
                        $textSeparatedArray[$rowKey][$columnKey]['class']="grid-heading";
                        break;
                    } else {
                        $textSeparatedArray[$rowKey][$columnKey]['class']= "mot-first-grid-item";
                    }
                }
                foreach ($diceRolls as $needle) {
                    if (is_numeric(strrpos($motivationColumn,$needle))) {
                        $textSeparatedArray[$rowKey][$columnKey]['class']="grid-heading";
                        break;
                    }
                }             
            } elseif ($rowKey == $rows-1) {
                $textSeparatedArray[$rowKey][$columnKey]['class']= "grid-bottom";
            } else {
                $textSeparatedArray[$rowKey][$columnKey]['class']= "mot-grid-item";
            }
            if (($rowKey > 0) && ($columnKey > 0)) {
                $textSeparatedArray[$rowKey][$columnKey]['class'] = "grid-addon";
                $textSeparatedArray[$rowKey][$columnKey]['text'] = $motivationColumn;
            } 
            //if ((strlen($motivationColumn) - strrpos($motivationColumn, " ")<4)&&(!is_numeric(strrpos(substr($motivationColumn,-4),"MG")))){
            $isDiceRollNeeded =false;
            foreach ($diceRolls as $needle) {
                if (is_numeric(strrpos($motivationColumn,$needle))) {
                    $isDiceRollNeeded = true;
                }
            }
            if ($isDiceRollNeeded){
                if (is_numeric(strrpos($motivationColumn, " "))) {
                    $textSeparatedArray[$rowKey][$columnKey]['class'] .= " b";
                    $textSeparatedArray[$rowKey][$columnKey]['text'] = substr($motivationColumn, 0 , strrpos($motivationColumn, " ")) . " </span> <span class='right'>" . substr($motivationColumn, strrpos($motivationColumn, ' ') + 1,(strlen($motivationColumn))-1);
                  }else {
                    $textSeparatedArray[$rowKey][$columnKey]['text'] =  $motivationColumn;
                }
            } else {
                $textSeparatedArray[$rowKey][$columnKey]['text'] =  $motivationColumn;
            }
            
        }
    }
    $HTML = "<div " . (($noCols > 1)?" class='doubleGrids'":" class='grids'") . ">";
    foreach ($textSeparatedArray as $rowKey => $textSeparatedRow) {
        $HTML .= "<div class='{$textSeparatedRow[0]["class"]}'>" . (($rowKey == 0)?"<div>":"") . "<span>{$textSeparatedRow[0]["text"]}</span></div>" . (($rowKey == 0)?"</div>":"");
        if ($noCols>1) {
            if (isset($textSeparatedRow[1])&&$textSeparatedRow[1]["text"] != "") {
                $HTML .= "<div class='{$textSeparatedRow[1]["class"]}'>" . (($rowKey == 0)?"<div>":"") . "<span>" . $textSeparatedRow[1]["text"] . (($noCols>2)?"|".$textSeparatedRow[2]["text"]:"") . "</span></div>" . (($rowKey == 0)?"</div>":"");
            } elseif ($rowKey % 2 == 1&&$rowKey>2) {
                $HTML .= "<div class='grid-addon'></div>";
            } else {
                $HTML .= "<div></div>";
            }
        }
    }   
    $HTML .= "</div>";
    return $HTML;
}

function saveBox($platoonSaveText, $platoonSaveChanged = ""){
    $HTML = "<div class='Armour'>{$platoonSaveChanged}";
    foreach (explode("\n",$platoonSaveText,3) as $key1 => $row3){
        $lastSpace = strrpos($row3, " ");
        $HTML .= "<div>
                <span class='bgBlack'>". substr($row3, 0 , (int)$lastSpace) . " </span> <span class='right'>" . ($lastSpace === false ? $row3 : substr($row3, $lastSpace + 1)) . "</span><br>
            </div>";
    }
    $HTML .=  "
        </div>";
    return $HTML;
}

function roundAwayFromZero($v) {
    //had to add for hungarian volunteer rifle.. check so they work when finding the other reason this exists
    if ($v > 1) return (int)round($v);
    if ($v < 1&&($v > 0)) return (int)round($v);
    if ($v > 0) return (int)ceil($v);
    if ($v < 0) return (int)floor($v);
    return 0;
}

function addPlatoonCardToBoxPlatoon($platoonCards, &$boxesPlatoonsDataFormation, $currentBoxNr, $platoonInBox, &$query, $formationNr,$currentBoxInFormation=false) {
    if (!$currentBoxInFormation) {
        $currentBoxInFormation = "{$boxesPlatoonsDataFormation["currentFormation"]}-{$currentBoxNr}";
    }
    
    $cardsPrerequisitAddOnEvalSource ="";
    for ($cardPrerequisitIndex=0; $cardPrerequisitIndex < 20; $cardPrerequisitIndex++) { 
        $cardsPrerequisitAddOnEvalSource .= isset($query[$currentBoxInFormation . "Card" . $cardPrerequisitIndex])? (($cardPrerequisitIndex>0&&$cardsPrerequisitAddOnEvalSource!=""?"|":"") . $query[$currentBoxInFormation . "Card" . $cardPrerequisitIndex]):"";
    }
    $cardsPrerequisitEvalSource = isset($query["{$formationNr}-Card"])?$query["{$formationNr}-Card"]:"";
    $cardsPrerequisitEvalSource .= isset($query["1-Card"])?$query["1-Card"]:"";
    
    for ($i=0; $i < 6; $i++) { 
        $cardsPrerequisitEvalSource .= isset($query["{$currentBoxInFormation }uCd{$i}"])?$query["{$currentBoxInFormation }uCd{$i}"]:"";
    }
    $cardIndex = 0;
    $cardArray = [];

    foreach ($query as $key => $value) {
        if (strpos($key, $currentBoxInFormation . "Card") === 0) {
            $cardArray[$key] =$value;
        }
    }
    // the Warrior and limited-card markers can come from an old link: trust them only while a box still holds that card
    $cardIsHeld = function ($code, $box = null) use (&$query) {
        foreach ($query as $key => $value) {
            if (is_string($value)&&strpos($value, (string)$code) === 0&&preg_match('/^' . ($box === null ? '.+' : preg_quote($box, '/')) . 'Card\d+$/', $key)) {
                return true;
            }
        }
        return false;
    };
    if (!empty($query["Warrior"])&&!(is_string($query["Warrior"])&&$cardIsHeld($query["Warrior"]))) {
        unset($query["Warrior"]);
    }
    if ($boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["selected"]??false) {
        if (isset($platoonCards)&&query_exists($platoonCards))
        foreach ($platoonCards as $PlatoonCardRow) {
            $typePlatoonEval = ($PlatoonCardRow["platoonTypes"]== "")||
                                ($PlatoonCardRow["platoonTypes"]== "Platoon")||
                                is_numeric(strpos($boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["box_type"],$PlatoonCardRow["platoonTypes"]));
            $cardPlatoonEval = (!$PlatoonCardRow["onlyAddCard"]||$PlatoonCardRow["card"]==$boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["title"]);
            $thisCardIsLimitedaAndUsedSomewhereElse = (!empty($query[$PlatoonCardRow["code"]]) && $query[$PlatoonCardRow["code"]]!=$currentBoxInFormation && is_string($query[$PlatoonCardRow["code"]]) && $cardIsHeld($PlatoonCardRow["code"], $query[$PlatoonCardRow["code"]]));
            $generalEval = !$thisCardIsLimitedaAndUsedSomewhereElse&&$PlatoonCardRow["platoon"] == $boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["platoon"] && isset($PlatoonCardRow["code"])&&$cardPlatoonEval&&$typePlatoonEval;
            
            if ($generalEval) {
                if (isset($query["dPs"])&&($query["dPs"]=="true")&&(!empty($PlatoonCardRow["dynamicPoints"]))) {
                    $PlatoonCardRow["cost"] = $PlatoonCardRow["dynamicPoints"];
                }
                if (is_array($PlatoonCardRow["cost"])) {
                    $useCost = (int)$PlatoonCardRow["cost"][0];
                } else {
                $useCost = $PlatoonCardRow["cost"];
                }
                $cardIndex++;
                $cardsPrerequisitEval = true;
                if ((!empty($PlatoonCardRow["prerequisite"])&&!is_numeric(strpos($currentBoxInFormation,"BlackBox")))
                    &&$PlatoonCardRow["prerequisite"]!="Warrior"
                    &&$PlatoonCardRow["prerequisite"]!="AddOn"
                    &&$PlatoonCardRow["prerequisite"]!="Limited"
                    &&$PlatoonCardRow["prerequisite"]!="Remove"
                    &&$PlatoonCardRow["prerequisite"]!="Block") {
                    $cardsPrerequisitEval =false;
                    $PlatoonCardRow["formcard"]  = true;
                    foreach (explode("|",$PlatoonCardRow["prerequisite"]) as $value) {
                        $cardsPrerequisitEval = is_numeric(strpos($cardsPrerequisitEvalSource,$value)) || $cardsPrerequisitEval;
                    }
                }
                if (!empty($PlatoonCardRow["prerequisite"])&&substr($PlatoonCardRow["prerequisite"],0,5)=="AddOn") {
                    $PlatoonCardRow["formcard"]  = false;
                    foreach (explode("|",$PlatoonCardRow["prerequisite"]) as $value) {
                        $cardsPrerequisitEval = is_numeric(strpos($cardsPrerequisitAddOnEvalSource,$value)) || $cardsPrerequisitEval;
                    }
                }
                
                if (!empty($PlatoonCardRow["prerequisite"])&&substr($PlatoonCardRow["prerequisite"],0,5)=="Block") {
                    $PlatoonCardRow["formcard"]  = false;
                    $cardsPrerequisitEval = true;
                }

                if ($generalEval) {
                    $cardInQuery =false;
                    
                    foreach ($cardArray as $key => $value) {
                        if ($PlatoonCardRow["code"]===$value) {
                            $cardInQuery =true;
                            break;
                        }
                    }
                    $PlatoonCardRow["disabled"] = !$cardsPrerequisitEval;
                    $thisCardEval = $cardInQuery || (($PlatoonCardRow["title"] != "")&&(($boxesPlatoonsDataFormation["formCard"]["title"]??"N/A") == $PlatoonCardRow["title"]));
                    if ((($boxesPlatoonsDataFormation["title"]??"") != $PlatoonCardRow["title"])&&(!empty($boxesPlatoonsDataFormation["formCard"]["title"]))&&($PlatoonCardRow["title"] != "")) {
                        unset($query[$currentBoxInFormation . "Card" . $cardIndex]);
                    }
                    $thisCost = roundAwayFromZero($useCost * 
                    $boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["boxSections"]["total"] * 
                    $PlatoonCardRow["pricePerTeam"]);

                    $thisCost = ($thisCost==0)?1:$thisCost;
                    if ($PlatoonCardRow["pricePerTeam"]!=0) {
                        $PlatoonCardRow["thisCost"] = $thisCost;
                    } else {
                        $PlatoonCardRow["thisCost"] = $useCost;
                    }
                    if (!empty($PlatoonCardRow["multiSelect"])) {
                        $optionsInCard = explode("|",$PlatoonCardRow["multiSelect"]);
                        $PlatoonCardRow["thisCost"] = $useCost;
                        for ($optionNumber=1; $optionNumber < $optionsInCard[0]+1; $optionNumber++) {

                            $PlatoonCardRow["options"][$optionNumber]["value"] = $optionNumber;
                            $PlatoonCardRow["options"][$optionNumber]["description"] = $optionsInCard[1];
                            $PlatoonCardRow["options"][$optionNumber]["cost"] = roundAwayFromZero($useCost * $optionNumber * ($PlatoonCardRow["pricePerTeam"]!=0?$PlatoonCardRow["pricePerTeam"]:1));
                            $cardInQuery = false;
                            foreach ($cardArray as $key => $value) {
                                if ($PlatoonCardRow["code"].$optionNumber===$value) {
                                    $cardInQuery =true;
                                    break;
                                }
                            }
                            
                            if ((empty($query["Warrior"])||(isset($query["Warrior"])&&$PlatoonCardRow["code"]==$query["Warrior"]||($PlatoonCardRow["prerequisite"]!="Warrior")))&&$cardInQuery&&$cardsPrerequisitEval) {
                                $PlatoonCardRow["options"][$optionNumber]["selected"] = true;
                                $PlatoonCardRow["thisCost"] = $useCost*$optionNumber;
                                $PlatoonCardRow["currentCost"] = $PlatoonCardRow["thisCost"];
                                $boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["platoonCost"] =($boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["platoonCost"]??0) + $PlatoonCardRow["options"][$optionNumber]["cost"];

                                if ($PlatoonCardRow["prerequisite"]=="Warrior") {
                                    $query["Warrior"] = $PlatoonCardRow["code"];
                                }
                                if (!empty($PlatoonCardRow["limited"])) {
                                    $query[$PlatoonCardRow["code"]] = $currentBoxInFormation;
                                }
                            }
                            if (!empty($query["Warrior"])&&$PlatoonCardRow["code"]!=$query["Warrior"]&&$PlatoonCardRow["prerequisite"]=="Warrior"&&$cardsPrerequisitEval) {
                                unset($query[$currentBoxInFormation . "Card" . $cardIndex]);
                            }
                        }
                    } else {

                        if ((empty($query["Warrior"])||(isset($query["Warrior"])&&$PlatoonCardRow["code"]==$query["Warrior"]||($PlatoonCardRow["prerequisite"]!="Warrior")))&&$thisCardEval&&$cardsPrerequisitEval) {
                            $PlatoonCardRow["selected"] = true;
                            $PlatoonCardRow["currentCost"] = $PlatoonCardRow["thisCost"];
                            while (isset($query[$currentBoxInFormation . "Card" . $cardIndex])&&$cardIndex <= 20) {
                                if (($PlatoonCardRow["code"] == $query[$currentBoxInFormation . "Card" . $cardIndex])) {
                                    break;
                                }
                                if (isset($query[$currentBoxInFormation . "Card" . $cardIndex])) {
                                    $cardIndex++;
                                }
                            }
                            foreach (array_keys($cardArray) as $oldSlot) {
                                if ($oldSlot !== $currentBoxInFormation . "Card" . $cardIndex&&($query[$oldSlot]??null) === $PlatoonCardRow["code"]) {
                                    unset($query[$oldSlot]); // the card moved to another slot
                                }
                            }
                            $query[$currentBoxInFormation . "Card" . $cardIndex] = $PlatoonCardRow["code"];
                            $boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["platoonCost"] =($boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["platoonCost"]??0) + $PlatoonCardRow["thisCost"];
                            if ($PlatoonCardRow["prerequisite"]=="Warrior") {
                                $query["Warrior"] = $PlatoonCardRow["code"];
                            }
                            if (!empty($PlatoonCardRow["limited"])) {
                                $query[$PlatoonCardRow["code"]] = $currentBoxInFormation;
                            }

                        }
                    }
                    while (isset($query[$currentBoxInFormation . "Card" . $cardIndex])&&$cardIndex <= 20) {
                        if (($PlatoonCardRow["code"] == $query[$currentBoxInFormation . "Card" . $cardIndex])) {
                            break;
                        }
                        if (isset($query[$currentBoxInFormation . "Card" . $cardIndex])) {
                            $cardIndex++;
                        }
                    }
                    $boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["platoonCards"][$cardIndex] = $PlatoonCardRow;

                    if ($thisCardEval) {
                        if ($PlatoonCardRow["replacedText"] == "After") {
                            $boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["title"] = $boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["title"] . $PlatoonCardRow["replaceWith"];
                        } elseif (($PlatoonCardRow["replacedText"] == "") && ($PlatoonCardRow["replaceWith"] != "")) {
                            $boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["title"] = $PlatoonCardRow["replaceWith"] . $boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["title"];
                        } elseif ($PlatoonCardRow["replaceWith"] != "") {
                            $boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["title"] = str_replace($PlatoonCardRow["replacedText"] , $PlatoonCardRow["replaceWith"], $boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["title"]);
                        }
                        if ((($boxesPlatoonsDataFormation["formCard"]["title"]??"N/A") == "")&&($PlatoonCardRow["title"] != "")) {
                            $boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["title"] = "{$PlatoonCardRow["title"]}: {$boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["title"]}";
                        }
                    }

                }
                if (!empty($query["Warrior"])&&$PlatoonCardRow["code"]!=$query["Warrior"]&&$PlatoonCardRow["prerequisite"]=="Warrior") {
                    unset($query[$currentBoxInFormation . "Card" . $cardIndex]);
                }
                if (!empty($query[$currentBoxInFormation . "Card" . $cardIndex])&&!$cardsPrerequisitEval&&($PlatoonCardRow["code"] === $query[$currentBoxInFormation . "Card" . $cardIndex])) {
                    unset($query[$currentBoxInFormation . "Card" . $cardIndex]);
                }
            }
        }
        if (isset($boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["platoonCards"])) {
            $tempArr1 = [];
            $boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["platoonCards"] = array_filter($boxesPlatoonsDataFormation["boxes"][$currentBoxNr][$platoonInBox]["platoonCards"], function ($card) use (&$tempArr1) {
                if (!in_array($card["code"], $tempArr1)) {
                    $tempArr1[] = $card["code"];
                    return true;
                }
                return false;
            });
        }
    }
}

function addUnitCardsToBoxPlatoon($unitCards,&$boxesPlatoonsData,$query,$currentBoxInFormation) {
    $cardIndex = 0;
    if (isset($unitCards)&&query_exists($unitCards)) {
        foreach ($unitCards as $unitCardKey => $unitCardRow) {
            if ($unitCardRow["unit"] == $boxesPlatoonsData["unitType"] && !empty($unitCardRow["code"])) {
                $cardIndex++;
                if ($unitCardRow["pricePerTeam"] != "0") {
                $thisCost = round($unitCardRow["cost"] * $boxesPlatoonsData["boxSections"]["total"] * $unitCardRow["pricePerTeam"]);
                } else {
                    $thisCost = $unitCardRow["cost"];
                }
                if ($thisCost != 0) {
                    $thisCost = max($thisCost,1.0);
                }
                $unitCardRow["thisCost"] = $thisCost;
                if (isset($query[$currentBoxInFormation . "uCd" . $cardIndex])&&$unitCardRow["code"] === $query[$currentBoxInFormation . "uCd" . $cardIndex]) {
                    $unitCardRow["selected"] = true;
                    $boxesPlatoonsData["platoonCost"] += $unitCardRow["thisCost"];
                }
                $boxesPlatoonsData["uCard"][$cardIndex] = $unitCardRow;
            }
        }
    }
}

function generateTitleImanges($insignia, $title, $nation, $setInsignia = null) {
    $HTML = "";
    if ($setInsignia != null) {
        return "<img src='img/{$setInsignia}.svg'>";
    }
    foreach ($insignia as $row) {
        if ((strpos($title,$row["term"]) !== false)&&(($row["ntn"] == "")||(($nation == $row["ntn"])))) {
            $HTML  = "<img src='img/{$row['img']}.svg'>";
            break;
        }
    }

    if ($insignia instanceof mysqli_result) {
    mysqli_data_seek($insignia ,0);
}
    if (($HTML == "")&&(isset($nation))) {
        $HTML  .= "<img src='img/" . htmlspecialchars((string)$nation, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . ".svg'>";
    }
    return $HTML;
}

function platoonOptionChangedAnalysis($row, $platoonOptionHeaders, $platoonOptionOptions) {
    $platoonOptionChanged = [];
    $platoonOptionHeadersChanged = [];
    if (!empty($row["optionChange"])&&$row["optionChange"] != "Remove") {
        $code = $row["platoon"];
        // one option per line, numbered like the optionID of newPlatoonOptionChangedAnalysis
        foreach (explode("\n",$row["optionChange"]) as $optionNr => $replaceOptionValue) {
            $temp = explode("|",$replaceOptionValue);
            $description = $temp[0];
            $price = empty($temp[2])?0:floatval($temp[2]);
            for ($i=1; $i <= max(1,intval($temp[1]??1)); $i++) { 
                $platoonOptionChanged[] = array(
                    "code" => $code,
                    "description" => $description,
                    "nrOfOptions" => $i,
                    "optionSelection" => (string)$i,
                    "price" => (empty($temp[13])?$price:$price*$i),
                    "teams" => (empty($temp[3])?"":$temp[3]),
                    "removeTeam" => (empty($temp[4])?"":$temp[4]),
                    "image" => (empty($temp[5])?"":$temp[5]),
                    "addUnit" => (empty($temp[6])?"":$temp[6]),
                    "replaceText" => (empty($temp[7])?"":$temp[7]),
                    "ReplacementOrSufix" => (empty($temp[8])?"":$temp[8]),
                    "addSufixTo" => (empty($temp[9])?"":$temp[9]),
                    "dynamicPoints" => (empty($temp[10])?null:$temp[10])
                );
            }
            $platoonOptionHeadersChanged[$code][$optionNr] = ["code" => $code,"description" => $description, "oldNr" => $optionNr, "dynamicPoints" => ($optionNr==0?($row["optionChangeDp"]??""):""), "eachPrice" => !empty($temp[13])];
        }
    } elseif ((!empty($row["optionChange"])&&$row["optionChange"] == "Remove")) {
        $code = $row["platoon"];
        $platoonOptionHeaders[$code] =[];

        $platoonOptionHeadersChanged = $platoonOptionHeaders;
        $platoonOptionChanged = $platoonOptionOptions;
    } else {
        $platoonOptionHeadersChanged = $platoonOptionHeaders;
        $platoonOptionChanged = $platoonOptionOptions;
    }
    return [$platoonOptionHeadersChanged, $platoonOptionChanged];
}
function newPlatoonOptionChangedAnalysis($row, $platoonOptionHeaders) {
    $platoonOptionChanged = [];
    $platoonOptionHeadersChanged = [];
    if (!empty($row["optionChange"])&&$row["optionChange"] != "Remove") {
        $optionChangeRow = explode("\n",$row["optionChange"]);
        $optionNr=0;
        $code = $row["platoon"];
        foreach ($optionChangeRow as $replaceOptionValue) {
            $temp = explode("|",$replaceOptionValue);
            $platoonOptionHeadersChanged[] = array(
                "code" => $row["platoon"],
                "description" =>     (empty($temp[0])?"":$temp[0]),
                "nrOfOptions" =>    (empty($temp[1])?0:$temp[1]),
                "price" =>           (empty($temp[2])?0:floatval($temp[2])),
                "teams" =>           (empty($temp[3])?"":$temp[3]),
                "removeTeam" =>      (empty($temp[4])?"":$temp[4]),
                "image" =>           (empty($temp[5])?"":$temp[5]),
                "addUnit" =>         (empty($temp[6])?"":$temp[6]),
                "replaceText" =>     (empty($temp[7])?"":$temp[7]),
                "ReplacementOrSufix" =>  (empty($temp[8])?"":$temp[8]),
                "addSufixTo" =>          (empty($temp[9])?0:$temp[9]),
                "dynamicPoints" =>       ($optionNr==0&&!empty($row["optionChangeDp"])?$row["optionChangeDp"]:(empty($temp[10])?null:$temp[10])),
                "action" =>              (empty($temp[11])?"":$temp[11]),
                "numberaction" =>      (empty($temp[12])?"":$temp[12]),
                "eachPrice" =>       (empty($temp[13])?"":$temp[13]),
                "optionID" => $optionNr++
            );
        }
    } elseif ((!empty($row["optionChange"])&&$row["optionChange"] == "Remove")) {
        $code = $row["platoon"];
        $platoonOptionHeaders[$code] =[];
        $platoonOptionHeadersChanged = [];
    } else {
        $platoonOptionHeadersChanged = $platoonOptionHeaders;
    }
    return [$platoonOptionHeadersChanged, $platoonOptionChanged];
}

// -------------------------------------------------------------------------------------
// -------------------------------------------------------------------------------------
// -------------------- list print functions -------------------------------------------
// -------------------------------------------------------------------------------------
// -------------------------------------------------------------------------------------

function generateHtmlGrid($dataString) {
    // Split the data string into rows
    $rows = explode("\n", trim($dataString));

    // First row contains headers, the rest are data rows
    $headers = explode("|", array_shift($rows));
    $dataRows = array_map(fn($row) => explode("|", $row), $rows);

    // Calculate the number of columns
    $columnCount = count($headers);

    // Start building the HTML grid
    $html = "<div class='inside-grid-container' style='display: grid; grid-template-columns: repeat({$columnCount}, auto);'>\n";

    // Add header cells
    foreach ($headers as $header) {
        $html .= "<div class='inside-grid-header'>{$header}</div>\n";
    }

    // Add data cells
    foreach ($dataRows as $dataRow) {
        foreach ($dataRow as $data) {
            if (is_numeric(strpos($data,"EOS"))) {
                break;
            }
            $html .= "<div class='inside-grid-cell'>{$data}</div>\n";
        }
    }

    // Close the grid container
    $html .= "</div>";

    return $html;
}

function configChangedGenerate($formationDbRow, $platoonConfig) {
    $platoonConfigChanged = [];
    if (isset($formationDbRow["configChange"])&&$formationDbRow["configChange"]!="") {
        $configChangeRow = explode("\n",$formationDbRow["configChange"],14);

        foreach ($configChangeRow as $key => $value) {
            $temp = explode("|",$value);
            $platoonConfigChanged[] = array(
                "platoon" => $formationDbRow["platoon"], 
                "configuration" => str_replace("//","\n",$temp[0]), 
                "cost" => $temp[1], 
                "sections" => str_replace("!","|",$temp[2]),
                "actualSections" => str_replace("!","|",$temp[3]),
                "shortID" => $temp[4],
                "image" => str_replace("!","|",$temp[5]??""),
                "teams" => str_replace("!","|",$temp[6]??""),
                "nrOfTeams" => array_sum(explode("!",$temp[2],15)),
                "attachment" => isset($temp[7])?str_replace("!","|",$temp[7]):"",
                "dynamicPoints" =>(!empty($temp[8])?str_replace("!","|",$temp[8]):null)
            );
        }
    }
    else {
        foreach ($platoonConfig as $key => $value) {
            $platoonConfigChanged[$key] = $value;
        }
    }
    return $platoonConfigChanged;
}


// Helper function to update replaceUnitStats
function updateReplaceUnitStats(&$platoonCardMod, $source, $separator = "|") {
    $attributes = [
        "movement" =>  ["replaceMovement", 
                        "TACTICAL",
                        "TERRAIN_DASH",
                        "CROSS_COUNTRY_DASH",
                        "ROAD_DASH",
                        "CROSScheck"],
        "save" =>       ["replaceSave",     "ARMOUR_SAVE"],
        "Keyword" =>    ["replaceKeyword",  "removeKeyword",    "addKeyword"],
        "Motivation" => ["replaceMotivation"]
    ];
    $exploded = explode($separator,$source);
    $attribute = $exploded[0];
    if (isset($attributes[$attribute])) {
        foreach ($attributes[$attribute] as $index => $attr) {
            if (isset($attributes[$attribute])) {
                foreach ($attributes[$attribute] as $index => $attr) {
                    $platoonCardMod[$attr] = ($attr == "ARMOUR_SAVE") ? str_replace($separator, "\n", substr($source, strpos($source, $separator) + 1)) : $exploded[$index];
                }
            }
        }
    }
}

function updateNonEmptyPlatoonCardMod(&$platoonCardMod, $platoonIndex, $CardRow, $attachment = false) {
    foreach ($CardRow as $subKey => $subRow) {
        if (!empty($subRow)) {
            if ($attachment) {
                if (empty($platoonCardMod[$platoonIndex]["Warrior"])&&empty($platoonCardMod[$platoonIndex]["attachment"][$subKey])) {
                    if (isset($platoonCardMod[$platoonIndex]["attachment"])&&!is_string($platoonCardMod[$platoonIndex]["attachment"])) {
                        $platoonCardMod[$platoonIndex]["attachment"][$subKey] = $subRow;
                    }
                }
            } else {
                if (empty($platoonCardMod[$platoonIndex]["Warrior"]) || empty($platoonCardMod[$platoonIndex][$subKey])) {
                    $platoonCardMod[$platoonIndex][$subKey] = $subRow;
                }
            }
        }
    }
}


function calculateCost($formCardRow, $boxRow) {
    $thisCost = $formCardRow["cost"];
    if (!empty($formCardRow["pricePerTeam"]) && $formCardRow["pricePerTeam"] != 0.0) {
        $thisCost *= $boxRow["nrOfTeams"] * $formCardRow["pricePerTeam"];
    }
    $thisCost = round($thisCost > 0.0 ? max($thisCost, 1.0) : ($thisCost == 0.0 ? 0 : min($thisCost, -1.0)));
    return $thisCost;
}

function calculatePlatoonCost($cardRowPlatoon, $boxRow) {
    $thisCost = (isset($cardRowPlatoon["dynamicPoints"]) && $cardRowPlatoon["dynamicPoints"]!=""?$cardRowPlatoon["dynamicPoints"]:$cardRowPlatoon["cost"]);
    
    if ($cardRowPlatoon["pricePerTeam"] != 0.0) {
        //had to add for hungarian volunteer rifle.. check so they work when finding the other reason this exists
        // sections can count squads, so it is only the last resort
        $nrOfTeams = ($boxRow["nrOfTeamsOld"] ?? 0) ?: (($boxRow["nrOfTeams"] ?? 0) ?: array_sum(explode("|", $boxRow["sections"] ?? "")));
        $thisCost = $thisCost * $nrOfTeams * $cardRowPlatoon["pricePerTeam"];
    }
    return round($thisCost > 0.0 ? max($thisCost, 1.0) : ($thisCost == 0.0 ? 0 : floor($thisCost))); // rounds down like roundAwayFromZero in the builder
}

function updatePlatoonAttribute(&$platoonCardMod, $platoonIndex, $cardRowPlatoon, $attribute) {
    if ($cardRowPlatoon[$attribute] !== "") {
        if ($platoonCardMod[$platoonIndex][$attribute] == "") {
            $platoonCardMod[$platoonIndex][$attribute] = $cardRowPlatoon[$attribute];
        }
        if (!empty($platoonCardMod[$platoonIndex]["Warrior"])) {
            $platoonCardMod[$platoonIndex][$attribute] = !empty($cardRowPlatoon[$attribute]) ? $cardRowPlatoon[$attribute] : $platoonCardMod[$platoonIndex][$attribute];
        }
    }
}

function appendImage($platoonCardMod, $platoonIndex, $image, $imageNumbers) {
    return (array_key_exists("image", $platoonCardMod[$platoonIndex]) ? 
            $platoonCardMod[$platoonIndex]["image"] : "") . 
            str_repeat("<img src='img/{$image}.svg'>", $imageNumbers);
}

function createAttachment($exploded, $platoonIndex, $cardRowPlatoon) {
    return ["code" => $exploded[2], "platoonIndex" => $platoonIndex, "title" => $cardRowPlatoon["title"]];
}

function printBoxImageAndGeneratePlatoonOptionsHTML($platoonOptionHeaders, $platoonOptionOptions,$boxRow, &$configRow, $query, &$weaponsTeamsInForce, &$attachmentsInForce, $platoonIndex, $currentFormation, $unitCardImage, &$platoonCardMod, $currentBoxInFormation=null) {
    $optionsHTML = generatePlatoonOptionsPrintHTML($platoonOptionHeaders, $platoonOptionOptions,$boxRow, $configRow, $query, $weaponsTeamsInForce, $attachmentsInForce, $platoonIndex, $currentFormation, $platoonsInForce, $currentBoxInFormation);
    $boxImageHTML = "";//printBoxImageHTML($boxRow, $configRow, $weaponsTeamsInForce, $attachmentsInForce, $platoonIndex, $currentFormation, $unitCardImage, $platoonCardMod);
    return  [$boxImageHTML,$optionsHTML];
}

function generatePlatoonOptionsPrintHTML($platoonOptionHeaders, $platoonOptionOptions,$boxRow, &$configRow, $query, &$weaponsTeamsInForce, &$attachmentsInForce, $platoonIndex, $currentFormation, &$platoonsInForce =[],$currentBoxInFormation=null) {

    $sections = explode("|",$configRow["sections"],15);
    $configImage = explode("|",$configRow["image"],15);
    $configTeams = explode("|",$configRow["teams"],15);

    if (isset($configRow["actualSections"])) {
        foreach (explode("|", $configRow["actualSections"], 15) as $key => $boxSection) {

            $parts = explode("x", $boxSection, 15);
            if (count($parts) > 1) {
                $numbersOfTeams = (int)round((float)str_replace(',', '.', $parts[0])*intval($parts[1])); // 1,5x2 is 3 teams
            } else {
                $numbersOfTeams = $boxSection;
            }
            $explodeNumberTeams[$key] = $numbersOfTeams;
        }
    }
    $currentPlatoon = $boxRow["platoon"];
    if (!isset($currentBoxInFormation)) {
        $currentBoxInFormation = $currentFormation ."-" . ($boxRow["box_nr"]??"");
    }
    $optionsHTML ="";
    if (isset($platoonOptionHeaders[$currentPlatoon])) {
        foreach ($platoonOptionHeaders[$currentPlatoon] as $key5 => $row5) {
        if  ($row5["code"] == $currentPlatoon){

            foreach($platoonOptionOptions as $platoonOptionOptionsRow) {

                if  (($platoonOptionOptionsRow["code"] == $currentPlatoon)&&($row5["description"] == $platoonOptionOptionsRow["description"])) {

                    if ((isset($query[$currentBoxInFormation . "Option" .$row5["oldNr"]])&&$platoonOptionOptionsRow["optionSelection"] == $query[$currentBoxInFormation . "Option" .$row5["oldNr"]])||$platoonOptionOptionsRow["optionSelection"] === ($query[$currentBoxInFormation . "Op" . $key5]??"")) {
                        $platoonsInForce[$platoonIndex]["option"][] = $platoonOptionOptionsRow["description"];
                        $teamadded = false;

                        if ($platoonOptionOptionsRow["teams"] != "") {
                            
                            if ($platoonOptionOptionsRow["removeTeam"]  != "") {
                                
                                foreach ($configTeams as $key => $value) {

                                    if ($value == $platoonOptionOptionsRow["removeTeam"]) {

                                        if ($platoonOptionOptionsRow["addSufixTo"] != ""&&is_numeric(strpos(" " . $configImage[$key]." ", $platoonOptionOptionsRow["addSufixTo"]))&&$platoonOptionOptionsRow["addSufixTo"][0]=="-") {
                                            $configTeams[$key] =$platoonOptionOptionsRow["teams"];
                                            
                                            $configImage[$key] = str_replace($platoonOptionOptionsRow["replaceText"], $platoonOptionOptionsRow["ReplacementOrSufix"], $configImage[$key]);
                                            $teamadded = true;
                                            continue 1;
                        } 
                                        if (($explodeNumberTeams[$key]==1||$key==0)&&is_numeric(strpos( $configImage[$key],"nfantry" ))) {
                                            continue 1;
                                        }
                                        $explodeNumberTeams[$key] -= ($platoonOptionOptionsRow["optionSelection"]==1&&$platoonOptionOptionsRow["nrOfOptions"] == $platoonOptionOptionsRow["optionSelection"])?$platoonOptionOptionsRow["optionSelection"]:$platoonOptionOptionsRow["nrOfOptions"];
                                        if ($explodeNumberTeams[$key]<=0) {
                                            unset($configTeams[$key]);
                                            unset($explodeNumberTeams[$key]);
                                            unset($configImage[$key]);
                                            unset($sections[$key]);
                                        }
                                        break;
                                    }
                                    if ($platoonOptionOptionsRow["teams"] == $value&&!$teamadded&&($explodeNumberTeams[$key]>1||$key>0)) {
                                        $explodeNumberTeams[$key] += ($platoonOptionOptionsRow["optionSelection"]==1&&$platoonOptionOptionsRow["nrOfOptions"] == $platoonOptionOptionsRow["optionSelection"])?$platoonOptionOptionsRow["optionSelection"]:$platoonOptionOptionsRow["nrOfOptions"];
                                        $teamadded = true;
                        }
                                }
                                
                                if (!$teamadded) {
                                    $configTeams[] = $platoonOptionOptionsRow["teams"];
                                    $explodeNumberTeams[] = ($platoonOptionOptionsRow["optionSelection"]==1&&$platoonOptionOptionsRow["nrOfOptions"] == $platoonOptionOptionsRow["optionSelection"])?$platoonOptionOptionsRow["optionSelection"]:$platoonOptionOptionsRow["nrOfOptions"];
                                    $configImage[] = $platoonOptionOptionsRow["ReplacementOrSufix"];
                                    $teamadded = true;
                                }
                            } 

                            if (($platoonOptionOptionsRow["image"] != "")&&!$teamadded&&($platoonOptionOptionsRow["addSufixTo"] == "")&&!is_numeric(strpos($platoonOptionOptionsRow["teams"], "faust"))) {
                                $configImage[] = $platoonOptionOptionsRow["image"];
                                $configTeams[] = $platoonOptionOptionsRow["teams"];
                                $explodeNumberTeams[] = ($platoonOptionOptionsRow["optionSelection"]==1&&$platoonOptionOptionsRow["nrOfOptions"] == $platoonOptionOptionsRow["optionSelection"])?$platoonOptionOptionsRow["optionSelection"]:$platoonOptionOptionsRow["nrOfOptions"];
                                $sections[] = ($platoonOptionOptionsRow["optionSelection"]==1&&$platoonOptionOptionsRow["nrOfOptions"] == $platoonOptionOptionsRow["optionSelection"])?$platoonOptionOptionsRow["optionSelection"]:$platoonOptionOptionsRow["nrOfOptions"];
                            } elseif (!$teamadded) {
                                $sufixTo = $platoonOptionOptionsRow["addSufixTo"] ?: ($platoonOptionOptionsRow["ReplacementOrSufix"]=="-Pf"?"Infantry":""); // -Pf rows leave it empty
                                foreach ($configImage as $key => $value) {
                                    if ($sufixTo&&is_numeric(strpos($value, $sufixTo))) {
                                        $configImage[$key] .= $platoonOptionOptionsRow["ReplacementOrSufix"];
                                    }
                                }
                            }
                            $weaponsTeamsInForce[] = $platoonOptionOptionsRow["teams"];
                        }

                        $optionsHTML .= "&#9673; {$row5["description"]}". 
                        ($row5["dynamicPoints"] != ""?" (dyn. {$row5["dynamicPoints"]}p)":"") . 
                        (isset($row5["nrOfOptions"])&&$row5["nrOfOptions"]>1?" ({$platoonOptionOptionsRow["optionSelection"]} selected)":"") . 
                        " (" . ($row5["dynamicPoints"] != ""? intval($row5["dynamicPoints"])*(($row5["eachPrice"]??true)?intval($platoonOptionOptionsRow["optionSelection"]):1):$platoonOptionOptionsRow["price"]) ."p)<br>\n";

                        if ($platoonOptionOptionsRow["addUnit"] != "") {
                            $configRow["attachmentArray"][] = array("code" => $platoonOptionOptionsRow["addUnit"], "platoonIndex" => $platoonIndex, "title" => $platoonOptionOptionsRow["teams"]);
                        }
                    }
                }                                  
            }
            if ($platoonOptionOptions instanceof mysqli_result) {
                mysqli_data_seek($platoonOptionOptions ,0);
            }
            
        }
    }
    
    $configRow["sections"] = is_array($sections)?implode("|",$sections):$sections;
    $configRow["image"] = is_array($configImage)?implode("|",$configImage):$configImage;
    $configRow["teams"] = is_array($configTeams)?implode("|",$configTeams):$configTeams;
    $configRow["actualSections"] = is_array($explodeNumberTeams)?implode("|",$explodeNumberTeams):$explodeNumberTeams;
    }
    return $optionsHTML;

}


function printBoxImageHTML($boxRow, &$configRow, &$weaponsTeamsInForce, &$attachmentsInForce, $platoonIndex, $currentFormation, $unitCardImage, &$platoonCardMod) {
    $cardImages = [];
    if (!empty($platoonCardMod[$platoonIndex]["image"])) {
        if (is_numeric(strpos($platoonCardMod[$platoonIndex]["image"], "img src"))) {
            $cardImages = explode("<img src='img/", $platoonCardMod[$platoonIndex]["image"]);
            $temp = array_shift($cardImages);
            foreach ($cardImages as $key => &$value) {
                $value = substr($value,0,strpos($value,"."));
            }
        } else {
            $cardImages = explode("|", $platoonCardMod[$platoonIndex]["image"]);
        }
    }
    $cardImagestwo=[];
    foreach ($cardImages as $key => $value) {
        $cardImagestwo[] = $value;
    }
    $sections = explode("|",$configRow["sections"],15);
    $configImage = explode("|",$configRow["image"],15);
    $configImageOG = $configImage;
    $actualSections = explode("|",$configRow["actualSections"],15);
    $thisImageFiguresNumbers=[];
    $legitAddons = ["-Pf"];
    $illegalAddons = ["-Flamm","-2inch","-Bazooka","-LMG"];
    $baseImageName = "";
    $thisImageAddon=[];

    foreach ($actualSections as $key => $value) {
        $total = explode("x",$value);
        $total = is_numeric($total[1]??"")?(int)round((float)str_replace(',', '.', $total[0])*intval($total[1])):intval($value);
        $sections[$key] = $total;
        $thisImage  = $configImage[$key]??"";
        
        if (is_numeric(strpos($thisImage, "Infantry"))) {
            $thisImageFirst = substr($thisImage,0,strpos($thisImage,"5")?strpos($thisImage,"5"):(strpos($thisImage,"4")?strpos($thisImage,"4"):strpos($thisImage,"3")));
            if ($thisImageFirst =="") {
                $thisImageFirst = explode("-Pf",$thisImage);
                $thisImageFirst = $thisImageFirst[0];
                $thisImageFiguresNumbers[$key][1] = "3";
                $thisImageFiguresNumbers[$key][2] =$thisImageFiguresNumbers[$key][1];
            } else {
                $thisImageFiguresNumbers[$key][1] = strlen($thisImageFirst) == 0?"3":$thisImage[strlen($thisImageFirst)];
                $thisImageFiguresNumbers[$key][2] = strlen($thisImageFirst) == 0?"3":(is_numeric($thisImage[strlen($thisImageFirst)+2]??"")?$thisImage[strlen($thisImageFirst)+2]:$thisImageFiguresNumbers[$key][1]-1); // not the P of 'X3-Pf'
                if (str_replace($illegalAddons,"",$thisImage)!=$thisImage) {
                    foreach ($illegalAddons as $addon) {
                        if (is_numeric(strpos($thisImage, $addon))) {
                            $thisImageFiguresNumbers[$key][2] = $addon;
                            break;
                        }
                    }
                }
            }

            if ($thisImageFiguresNumbers[$key][1]==$thisImageFiguresNumbers[$key][2]) {
                $thisImageFiguresNumbers[$key][1] = $thisImageFiguresNumbers[$key][1] . "a";
                $thisImageFiguresNumbers[$key][2] = $thisImageFiguresNumbers[$key][2] . "b";
            }
            $thisImageAddon[$key] =  substr($thisImage,strrpos($thisImage,"-"));
            if (str_replace($legitAddons,"",$thisImageAddon[$key])==$thisImageAddon[$key]) {
                $thisImageAddon[$key] ="";
            }
            $configImage[$key] = ($thisImageFirst == "")?$configImage[$key]:$thisImageFirst;
            $baseImageName = substr($configImage[$key],0,strpos($configImage[$key],"-",2));
            $baseImageName = $baseImageName==""?$configImage[$key]:$baseImageName;
        }
    }

    $tempConfigImage = [];
    $tempOGConfigImage = [];
    foreach ($configImage as $key => $boxImage) {

        for ($i=0; $i < ($sections[$key]??1); $i++) {
            if (is_numeric(strpos($boxImage, "Infantry"))) {
                $temp = "".(fmod($i,2)==0?$thisImageFiguresNumbers[$key][1]??"":$thisImageFiguresNumbers[$key][2]??"");
                if (is_numeric(strpos($boxImage, "Kom"))) {
                    $pC = $tempConfigImage[0];
                    unset($tempConfigImage[0]);
                    array_unshift($tempConfigImage,$pC, $boxImage . $temp . ($thisImageAddon[$key]??""));
                } else {
                    $tempConfigImage[] = $boxImage . $temp . ($thisImageAddon[$key]??"");
                }
            } else {
                $tempConfigImage[] = $boxImage;
            }
            $tempOGConfigImage[] = $configImageOG[$key];
        } 
    }
    $boxImageHTML = "";
    if (isset($configRow["attachmentArray"])&&is_array($configRow["attachmentArray"])) {
        foreach ($configRow["attachmentArray"] as $attachments) {
            $attachmentsInForce[] = $attachments;
        }  
    } elseif (isset($configRow["attachmentArray"])&&$configRow["attachmentArray"]!="") {
        $attachmentsInForce[] = array("code" => $configRow["attachmentArray"]["addUnit"], "platoonIndex" => $platoonIndex, "title" => $configRow["attachmentArray"]["teams"] . ($platoonCardMod[$platoonIndex]["card"]??""));
    }

    // Initialize replacement counter for ReplaceTransport with string numbers (e.g., "P7")
    $replaceTransportCounter = 0;
    $replaceTransportMaxCount = null;
    if (isset($platoonCardMod[$platoonIndex]["ReplaceImg"]) &&
        isset($platoonCardMod[$platoonIndex]["replaceLimitFromString"])) {
        // Use the P-format limit stored during card modification parsing
        $limitString = $platoonCardMod[$platoonIndex]["replaceLimitFromString"];
        if (is_string($limitString) && $limitString[0] == "P") {
            // Extract divisor from P-format (e.g., "P1" = 1 per 1, "P7" = 1 per 7)
            $divisor = intval(substr($limitString, 1));
            if ($divisor > 0) {
                // Different semantics for transport vs. generic Replace cards:
                // - For transport-style cards (marked with 'transport'), count non-target units (infantry/support)
                //   and compute replacements as floor(nonTargetCount / divisor) (keeps older behaviour).
                // - For generic Replace cards (no 'transport' flag), count target items and compute
                //   replacements as ceil(targetCount / divisor) so P1 replaces each matching item.
                if (!empty($platoonCardMod[$platoonIndex]["transport"])) {
                $unitCount = 0;
                foreach ($tempConfigImage as $img) {
                    $isReplaceTarget = ($img == $platoonCardMod[$platoonIndex]["ReplaceImg"]);
                    if (!$isReplaceTarget) {
                        $unitCount++;
                    }
                }
                    // Transport: allowed replacements = floor(non-target units / divisor)
                $replaceTransportMaxCount = intval($unitCount / $divisor);
                } else {
                    $targetCount = 0;
                    foreach ($tempConfigImage as $img) {
                        if ($img == $platoonCardMod[$platoonIndex]["ReplaceImg"]) {
                            $targetCount++;
                        }
                    }
                    // Generic Replace: replacements = ceil(targetCount / divisor)
                    $replaceTransportMaxCount = ($targetCount > 0) ? intval(ceil($targetCount / $divisor)) : 0;
                }
            }
        }
    }

    $tempConfigImage = array_merge($tempConfigImage,$cardImagestwo);
        
    // Apply ReplaceImg replacements to handle transport image swaps (after merge to catch all images)
    if (isset($platoonCardMod[$platoonIndex]["ReplaceImg"])) {
        
        // For P-format limits (works for ReplaceTransport, Replace, etc.), remove all matching items and recalculate based on remaining units
        if (isset($replaceTransportMaxCount) && $replaceTransportMaxCount !== null) {
            // If this is a transport-style card, we keep the remove-all + rebuild approach
            // (transports are typically appended after counting supporting units).
            if (!empty($platoonCardMod[$platoonIndex]["transport"])) {
            // Step 1: Remove ALL instances of the item being replaced from the array
            $nonTransportImages = [];
            $removedCount = 0;
            foreach ($tempConfigImage as $boxImage) {
                if (!empty($boxImage) && $boxImage == $platoonCardMod[$platoonIndex]["ReplaceImg"]) {
                    $removedCount++;
            } else {
                    $nonTransportImages[] = $boxImage;
                }
            }            

            // Step 2: Count anything that is NOT the item being replaced (everything else is normal units, excluding HQ)
            $unitSupport = 0;
            foreach ($nonTransportImages as $img) {
                $unitSupport++;
            }            

            // Step 3: Calculate number of replacements needed using ceiling (round up)
            // P1 means 1 replacement per 1 unit, P7 means 1 per 7 units, so 9 items needs ceil(9/7) = 2 replacements
            $divisor = intval(substr($platoonCardMod[$platoonIndex]["replaceLimitFromString"], 1));
            $replacementsNeeded = ceil($unitSupport / $divisor);
            
            // Step 4: Rebuild array with non-replaced items + new items count
                // Only remove all matching items and rebuild if we actually need replacements.
                if ($replacementsNeeded > 0) {
            $tempConfigImage = $nonTransportImages;
            for ($i = 0; $i < $replacementsNeeded; $i++) {
                $tempConfigImage[] = $platoonCardMod[$platoonIndex]["replaceImgWith"];
            }
        } else {
                    // No replacements required: leave $tempConfigImage as it was (retains original images)
                }
            } else {
                // Generic Replace cards: perform in-place replacements up to the computed amount
                $replacementsNeeded = $replaceTransportMaxCount;
                $replaceDone = 0;
                foreach ($tempConfigImage as $key1 => $boxImage) {
                    if (!empty($boxImage) && $boxImage == $platoonCardMod[$platoonIndex]["ReplaceImg"]) {
                        if ($replaceDone < $replacementsNeeded) {
                            $tempConfigImage[$key1] = $platoonCardMod[$platoonIndex]["replaceImgWith"];
                            $replaceDone++;
                        }
                    }
                }
            }
        } else {
            // For non-P-format replacements (Replace|1|..., Team, etc.), do simple iteration-based replacement
            $replaceCount = 0;
            $limit = $platoonCardMod[$platoonIndex]["numbers"];
            
            foreach ($tempConfigImage as $key1 => $boxImage) {
                if (!empty($boxImage) && !empty($platoonCardMod[$platoonIndex]["ReplaceImg"]) && strpos($boxImage,$platoonCardMod[$platoonIndex]["ReplaceImg"]) !== false) {
                    // Check if we should perform the replacement based on numeric limit
                    $canReplace = (is_numeric($limit) && $limit > 0) || (is_string($limit) && $limit[0] != "P");
                    
                    if ($canReplace) {
                    $tempConfigImage[$key1] = $platoonCardMod[$platoonIndex]["replaceImgWith"];
                        $replaceCount++;
                        // Decrement numeric limit only
                        if (is_numeric($limit)) {
                            $limit--;
                }
                    }
                }
            }
        }
    }


    $sectionsSum = array_sum($sections);
    $previousImageIsInfantry = false;
    $isHQ = false;
    $lookupInfantryTerms = ["Infantry","MG","Bazooka","mortar","2inch","Piat","Bren Gun"];
    $thisIsKomi = False;
    foreach ($tempConfigImage as $key1 => $boxImage){
        if (substr($boxImage,-3)=="-Pf"&&!is_file(__DIR__."/img/{$boxImage}.svg")) { $boxImage = substr($boxImage,0,-3); } // no Panzerfaust art
        $isHQ = is_numeric(strpos($boxImage,"HQ"))||$isHQ;
        $thisImageISInfantry = (str_replace($lookupInfantryTerms,"",$boxImage)!=$boxImage)&&!is_numeric(strpos($boxImage,"Jeep"));
        $afterLastInfantry = $previousImageIsInfantry&&!$thisImageISInfantry;
        $previousImageIsInfantry= $thisImageISInfantry;
        $thisIsKomi = is_numeric(strpos($tempConfigImage[$key1+1]??"","Kom"))||$thisIsKomi;
        $infantryPC = ($key1 == 0)&&($sections[$key1] == 1)&&!is_numeric(strpos($tempConfigImage[$key1+1]??"","Kom"))&&is_numeric(strpos($boxImage,"Infantry"))&&!$isHQ||is_numeric(strpos($boxImage,"Kom"));
        $infantryX = is_numeric(strpos($boxImage,"Infantry"))&&is_numeric(strpos($boxImage,"x"));
        $threeOfFive = ($key1 == 2)&&($sectionsSum>4)&&!$thisImageISInfantry;
        $lastGun = ($sectionsSum == $key1)&&($configRow["unitType"] == "Gun");
        $breakBefore = ($afterLastInfantry&&!$isHQ||$lastGun)?"\n<br>\n":"";
        $break = ($infantryPC)?"\n<br>\n":"";
        $scaleClass = $sectionsSum>14?" scale":"";
        $komiClass = $thisIsKomi?" kom":"";
        $infantryClass = $thisImageISInfantry?" inf {$scaleClass}{$komiClass}":"";
        $boxImageHTML .= "{$breakBefore}{$unitCardImage}<span class='icon icon-white {$infantryClass}' data-icon='/img/{$boxImage}.svg'></span>{$break}";
    }
    
    return  str_replace("<br>\n\n<br>","<br>",$boxImageHTML) ; //.(isset($platoonCardMod[$platoonIndex])?$platoonCardMod[$platoonIndex]["image"]??"":"")
}
function configPrintHTML(&$configRow, $platoonIndex, &$weaponsTeamsInForce, &$attachmentsInForce, &$platoonCardMod) {
    $configHTML = [];
    $configCost = empty($configRow['dynamicPoints'])?$configRow['cost']:$configRow['dynamicPoints'];
    // addWeapon is alwauýs available from the database query

    if (!empty($platoonCardMod[$platoonIndex]["addWeapon"])) {
        $explodedTeam = explode("|",$platoonCardMod[$platoonIndex]["addWeapon"],5);
        if (count($explodedTeam)==2) {
            $replaceTeam = explode("!",$explodedTeam[1],7);          
            foreach (explode("!",$explodedTeam[0],7) as $key => $searchTeam) {
                $configRow["teams"] = str_replace($searchTeam, $replaceTeam[$key], $configRow["teams"]);
            }
        } elseif (count($explodedTeam)==1) {
            $configRow["teams"] .= "|".$explodedTeam[0];
        }
    }
    $explodeBaseTeams = explode("|",$configRow["teams"],10);
    $explodeNumberTeams = explode("|",$configRow["sections"],10);

    if ((isset($platoonCardMod[$platoonIndex]["ReplaceTeam"])&&!isset($platoonCardMod[$platoonIndex]["transport"]))||(isset($platoonCardMod[$platoonIndex]["transport"])&&(!$platoonCardMod[$platoonIndex]["transport"]))) {

        // sections can count squads, so the limit is compared with the evaluated actualSections
        actualSectionsEval(["teams" => "", "actualSections" => ($configRow["actualSections"]??"") ?: $configRow["sections"]], $actualTeams);
        $originalTeamTotal = array_sum(array_map('intval', array_intersect_key(explode("|",$actualTeams["sections"]), array_intersect($explodeBaseTeams, [$platoonCardMod[$platoonIndex]["originalTeam"]]))));

        foreach ($explodeBaseTeams as $key => $value) {
            if ($platoonCardMod[$platoonIndex]["originalTeam"]==$value) {
                if (isset($platoonCardMod[$platoonIndex]["numbers"])&&
                        is_string($platoonCardMod[$platoonIndex]["numbers"])&&$platoonCardMod[$platoonIndex]["numbers"][0] =="P") {
               
                            $configRow["teams"] = str_replace($platoonCardMod[$platoonIndex]["originalTeam"], $platoonCardMod[$platoonIndex]["ReplaceTeam"], $configRow["teams"]);
                } elseif (is_numeric($platoonCardMod[$platoonIndex]["numbers"]??"")&&$platoonCardMod[$platoonIndex]["numbers"] >= $originalTeamTotal) {
                    $explodeBaseTeams[$key] = $platoonCardMod[$platoonIndex]["ReplaceTeam"];
                    $configRow["teams"] = implode("|",$explodeBaseTeams);
                } else {
                    $explodeNumberTeams[$key] -= $platoonCardMod[$platoonIndex]["numbers"];
                    $configRow["teams"] .= "|" . $platoonCardMod[$platoonIndex]["ReplaceTeam"];
                    $explodeNumberTeams[] = $platoonCardMod[$platoonIndex]["numbers"];
                    $platoonCardMod[$platoonIndex]["attachment"] = $platoonCardMod[$platoonIndex]["ReplaceUnit"];
                }
            }
        }
        $configRow["sections"] = implode("|",$explodeNumberTeams);
    }
    if (isset($platoonCardMod[$platoonIndex]["team"])) {       
        $configRow["teams"] .= str_repeat("|".$platoonCardMod[$platoonIndex]["team"],$platoonCardMod[$platoonIndex]["numbers"]);

    }
    
    if (isset($platoonCardMod[$platoonIndex]["attachment"])&&isset($platoonCardMod[$platoonIndex]["numbers"])||isset($platoonCardMod[$platoonIndex]["cardPlatoonCode"])) {
        if ((is_string($platoonCardMod[$platoonIndex]["numbers"])&&$platoonCardMod[$platoonIndex]["numbers"][0] =="P")&&(isset($platoonCardMod[$platoonIndex]["image"])&&$platoonCardMod[$platoonIndex]["image"] !=="")) {

            $platoonCardMod[$platoonIndex]["image"] = str_repeat($platoonCardMod[$platoonIndex]["image"],ceil($configRow["nrOfTeams"]/(max(1,intval($platoonCardMod[$platoonIndex]["numbers"][1])))));
        } elseif (isset($platoonCardMod[$platoonIndex]["image"])) {
            //$platoonCardMod[$platoonIndex]["image"] = str_repeat($platoonCardMod[$platoonIndex]["image"],$platoonCardMod[$platoonIndex]["numbers"]);
        }
        if ((is_string($platoonCardMod[$platoonIndex]["numbers"])&&$platoonCardMod[$platoonIndex]["numbers"][0] =="P")&&(isset($platoonCardMod[$platoonIndex]["ReplaceImg"])||isset($platoonCardMod[$platoonIndex]["imageToAddPerTeam"]))) {
            
            $originalNrOfTeams = $configRow["nrOfTeams"];
            $combatTeamsOnly = $originalNrOfTeams; // default

            if (isset($platoonCardMod[$platoonIndex]["transport"])) {
                $sections = explode("|",$configRow["sections"],15);
                $sectionImages = explode("|",$configRow["image"],15);
                $configRowTeams = explode("|",$configRow["teams"],15);
                $tempConfigRow ="";
                $tempSectionsRow = "";
                $tempImageRow = "";
                
                foreach ($configRowTeams as $key => $boxTeams) {
                    if (($platoonCardMod[$platoonIndex]["originalTeam"]??"")==$boxTeams){
                        $combatTeamsOnly -= $sections[$key];
                        
                    } else {
                        $tempConfigRow .= ($key==0?"":"|") . $boxTeams;
                        $tempSectionsRow .= ($key==0?"":"|") . $sections[$key];
                        $tempImageRow .= ($key==0?"":"|") . $sectionImages[$key];
                    }
                }
            }

            if (isset($platoonCardMod[$platoonIndex]["attachment"])) {
                $platoonCardMod[$platoonIndex]["numbers"] = ceil(($combatTeamsOnly)/(max(1,intval($platoonCardMod[$platoonIndex]["numbers"][1]. ($platoonCardMod[$platoonIndex]["numbers"][2]??"")))));
            } else {
                $platoonCardMod[$platoonIndex]["perTeam"] =true;
            }
            if (isset($platoonCardMod[$platoonIndex]["transport"])&&!empty($platoonCardMod[$platoonIndex]["ReplaceTeam"])||isset($platoonCardMod[$platoonIndex]["imageToAddPerTeam"])) {
                $configRow["teams"] =$tempConfigRow . "|". ($platoonCardMod[$platoonIndex]["ReplaceTeam"]??"");
                $configRow["sections"] = $tempSectionsRow . "|". ($platoonCardMod[$platoonIndex]["numbers"]??"");
                // Only modify configRow["image"] if NOT doing ReplaceImg transport replacement
                // ReplaceImg replacements are handled in printBoxImageHTML
                if (!isset($platoonCardMod[$platoonIndex]["ReplaceImg"])) {
                $configRow["image"] = $tempImageRow. "|". ($platoonCardMod[$platoonIndex]["replaceImgWith"]??($platoonCardMod[$platoonIndex]["imageToAddPerTeam"]??""));
                }
            }
        }

        if (isset($platoonCardMod[$platoonIndex]["attachment"])) {
            $attachmentsInForce[] = array("code" => $platoonCardMod[$platoonIndex]["attachment"], "platoonIndex" => $platoonIndex, "title" => $platoonCardMod[$platoonIndex]["card"] . ($platoonCardMod[$platoonIndex]["title"]??"") );
        }
        if (isset($platoonCardMod[$platoonIndex]["cardPlatoonCode"])) {
            $attachmentsInForce[] = array("code" => $platoonCardMod[$platoonIndex]["cardPlatoonCode"], "platoonIndex" => $platoonIndex, "title" => $platoonCardMod[$platoonIndex]["card"]);
        }
        if (isset($platoonCardMod[$platoonIndex]["attachmentTeam"])) {
            $weaponsTeamsInForce[] = $platoonCardMod[$platoonIndex]["attachmentTeam"];
        }
    }
    if ($configRow["teams"] !="") {
        foreach (explode("|",$configRow["teams"],15) as $boxTeams){
            $weaponsTeamsInForce[] =  $boxTeams;
        }
    }
    if (isset($configRow["attachment"])&&$configRow["attachment"] != "") {
        $explodedAttachment = explode("|",$configRow["attachment"],15);
        foreach ($explodedAttachment as $eachAttachment) {
            $attachmentsInForce[] = array("code" => $eachAttachment, "platoonIndex" => $platoonIndex);
        }
    }
    $configHTML = str_replace("\n","<br>", $configRow["configuration"])."\n";
    return [$configCost, $configHTML];
}

function printPlatoonUnitCardHTML($unitCards, $boxRow, $query, &$platoonCardMod, &$attachmentsInForce, &$CardsInList, $currentBoxInFormation, $platoonIndex) {
    $unitCardImage ="";
    $cardsHTML ="";
    if (isset($unitCards)&&query_exists($unitCards)) {
        
        foreach ($unitCards as $unitCardRow) {
            
            if  (isset($boxRow["unitType"])&&($unitCardRow["unit"] == $boxRow["unitType"])&&(isset($unitCardRow["code"]))) {
                
                for ($cardIndex = 0; $cardIndex <=6; $cardIndex++){ 
                    if (isset($query[$currentBoxInFormation."uCd".$cardIndex])&&$unitCardRow["code"] == $query[$currentBoxInFormation."uCd".$cardIndex]) { 
                        if (!empty($unitCardRow["image"])) {
                            $unitCardImage .= "<img src='img/" . $unitCardRow["image"] . ".svg'>\n";
                            unset($unitCardRow["image"]);
                        }
                        $unitCardCost = $unitCardRow["cost"];
                        if ((float)($unitCardRow["pricePerTeam"]??0) != 0) { // same price as addUnitCardsToBoxPlatoon
                            $unitCardCost = round($unitCardCost * ($boxRow["nrOfTeamsOld"]??$boxRow["total"]??$boxRow["nrOfTeams"]??0) * $unitCardRow["pricePerTeam"]);
                            $unitCardCost = $unitCardCost != 0 ? max($unitCardCost,1.0) : 0;
                        }
                        $cardsHTML .= "<img src='img/cardSmall.svg'>{$unitCardRow["card"]} ({$unitCardCost}p)<br>";
                        updateNonEmptyPlatoonCardMod($platoonCardMod, $platoonIndex, $unitCardRow);


                        if (isset($unitCardRow["addWeapon"])&&$unitCardRow["addWeapon"] !== "") {
                            
                            $exploded = explode("|",$unitCardRow["addWeapon"]);

                            if ($exploded[0]=="Team") {
                                
                                $platoonCardMod[$platoonIndex]["numbers"] = $exploded[1];
                                $platoonCardMod[$platoonIndex]["attachment"] = $exploded[2];
                                if (array_key_exists("image",$platoonCardMod[$platoonIndex])) {
                                    $platoonCardMod[$platoonIndex]["image"] .= "<img src='img/{$exploded[3]}.svg'>";
                                } else {
                                    $platoonCardMod[$platoonIndex]["image"] = "<img src='img/{$exploded[3]}.svg'>";
                                }
                                $attachmentsInForce[] = array("code" => $exploded[2], "platoonIndex" => $platoonIndex, "title" => $unitCardRow["title"]);
                                if (isset($exploded[4])) {
                                    $platoonCardMod[$platoonIndex]["attachmentTeam"] = $exploded[4];
                                }
                            }

                        }
                        if ($unitCardRow["addUnit"]<>"") {
                            $attachmentsInForce[] = array("code" => $unitCardRow["addUnit"], "platoonIndex" => $platoonIndex, "title" => $unitCardRow["card"] . ((isset( $platoonCardMod[$platoonIndex]["card"])) ? $platoonCardMod[$platoonIndex]["card"]: ""));
                        }
                        $unitCardRow["thisCost"] = $unitCardCost;
                        $CardsInList[] = $unitCardRow;

                    }
                }
            }
        }
    }
    if_mysqli_reset($unitCards);
    return [$unitCardImage, $cardsHTML];
}

function printPlatoonCardHTML($platoonCards, $boxRow, $query, $currentBoxInFormation, $platoonIndex, &$platoonCardChange, &$platoonCardMod, &$CardsInList, &$platoonsInForce, $formationCardTitle, &$attachmentsInForce) {

    if (isset($platoonCards)&&query_exists($platoonCards)) {
        foreach ($platoonCards as $cardRowPlatoon) {
            if  (($cardRowPlatoon["platoon"] == $boxRow["platoon"])&&(isset($cardRowPlatoon["code"]))&&($cardRowPlatoon["platoonTypes"]==$boxRow["box_type"]||$cardRowPlatoon["platoonTypes"]==""||$cardRowPlatoon["platoonTypes"]=="Platoon")) {

                for ($cardIndex = 0; $cardIndex <=12; $cardIndex++){   
                    $queryKey = $currentBoxInFormation . "Card" . $cardIndex;
                    if (isset($query[$queryKey])&&$cardRowPlatoon["code"] == substr($query[$queryKey],0,6) ) {
                        $multiselect = substr($query[$queryKey],6,1);
                        updateNonEmptyPlatoonCardMod($platoonCardMod, $platoonIndex, $cardRowPlatoon);

                        if ($cardRowPlatoon["prerequisite"]=="Warrior") {
                            $platoonCardMod[$platoonIndex]["Warrior"] = "Warrior";
                        }
                        if ($cardRowPlatoon["prerequisite"]!=="Warrior"){
                            updateNonEmptyPlatoonCardMod($platoonCardMod, $platoonIndex, $cardRowPlatoon, true);
                            if (isset($platoonCardMod[$platoonIndex]["attachment"])&&!is_string($platoonCardMod[$platoonIndex]["attachment"])) {
                                $platoonCardMod[$platoonIndex]["attachment"]["replaceUnitStats"] = "";
                            }
                        }
                        
                        updatePlatoonAttribute($platoonCardMod, $platoonIndex, $cardRowPlatoon, "motivation");
                        updatePlatoonAttribute($platoonCardMod, $platoonIndex, $cardRowPlatoon, "skill");
                        updatePlatoonAttribute($platoonCardMod, $platoonIndex, $cardRowPlatoon, "isHitOn");
                        if (!empty($platoonCardMod[$platoonIndex]["attachment"])&&is_array($platoonCardMod[$platoonIndex]["attachment"])&&$cardRowPlatoon["prerequisite"]!=="Warrior") {
                            $platoonCardMod[$platoonIndex]["attachment"]["skill"] = !empty($cardRowPlatoon["skill"])?$cardRowPlatoon["skill"]:null;
                            $platoonCardMod[$platoonIndex]["attachment"]["motivation"]=!empty($cardRowPlatoon["motivation"])?$cardRowPlatoon["motivation"]:null;
                            $platoonCardMod[$platoonIndex]["attachment"]["isHitOn"]=!empty($cardRowPlatoon["isHitOn"])?$cardRowPlatoon["isHitOn"]:null;
                        }
                        if ($cardRowPlatoon["replaceUnitStats"] !== "") {
                            $exploded = explode("|",$cardRowPlatoon["replaceUnitStats"]);    // Handle multiple replacements
                            if ($exploded[0] == "multiple") {
                                foreach ($exploded as $eachInExploded) {
                                    updateReplaceUnitStats($platoonCardMod[$platoonIndex], $eachInExploded, "!");
                                }
                            } else {
                                // Handle single replacement
                                updateReplaceUnitStats($platoonCardMod[$platoonIndex], $cardRowPlatoon["replaceUnitStats"]);
                            }
                        }
                        if (!empty($cardRowPlatoon["addWeapon"])) {
                            $exploded = explode("|",$cardRowPlatoon["addWeapon"]);
                            $type = $exploded[0];
                            if (strlen($query[$currentBoxInFormation . "Card" . $cardIndex])>6) {
                                $numbers = (int)substr($query[$currentBoxInFormation . "Card" . $cardIndex],6,1);
                            } else {
                                $numbers = $exploded[1];
                            }
                            $imageNumbers = (is_string($numbers)&&$numbers[0]=="P") ? (int)substr($numbers, 1, 2) : (int)$numbers;

                            switch ($type) {
                                case "Team":
                                    $platoonCardMod[$platoonIndex]["numbers"] = $numbers;
                                    $platoonCardMod[$platoonIndex]["attachment"] = $exploded[2];
                                    if (!is_string($numbers)||$numbers[0]!="P") {
                                        $platoonCardMod[$platoonIndex]["image"] = appendImage($platoonCardMod, $platoonIndex, $exploded[3], $imageNumbers);
                                    } else {
                                        $platoonCardMod[$platoonIndex]["imageToAddPerTeam"] = $exploded[3];
                                        $platoonCardMod[$platoonIndex]["transport"] = true;
                                    }

                                    if (isset($exploded[4])) {
                                        $platoonCardMod[$platoonIndex]["attachmentTeam"] = $exploded[4];
                                    }
                                    $attachmentsInForce[] = createAttachment($exploded, $platoonIndex, $cardRowPlatoon);
                                    break;
                                case "ReplaceTransport":
                                    $platoonCardMod[$platoonIndex] = array_merge($platoonCardMod[$platoonIndex],[
                                        "numbers" => $numbers,
                                        "replaceLimitFromString" => $exploded[1],  // Store the P7 value for replacement decisions
                                        "attachment" => $exploded[2],
                                        "originalTeam" => $exploded[3],
                                        "ReplaceTeam" => $exploded[4],
                                        "ReplaceImg" => $exploded[5],
                                        "replaceImgWith" => $exploded[6],
                                        "transport" => true,
                                        "ReplaceUnit" => ""
                                    ]);
                                    $attachmentsInForce[] = createAttachment($exploded, $platoonIndex, $cardRowPlatoon);
                                    break;
                                case "WeaponsTeam":
                                    $platoonCardMod[$platoonIndex]["numbers"] = $numbers;
                                    $platoonCardMod[$platoonIndex]["team"] = $exploded[2];
                                    $platoonCardMod[$platoonIndex]["image"] = appendImage($platoonCardMod, $platoonIndex, $exploded[3], $imageNumbers);
                                    break;
                                case "Replace":
                                    $platoonCardMod[$platoonIndex]["numbers"] = $numbers;
                                    if ($exploded[3] != "N/A") {
                                        $platoonCardMod[$platoonIndex] = array_merge($platoonCardMod[$platoonIndex], [
                                            "cardPlatoonCode" => $exploded[2],
                                            "originalTeam" => $exploded[3],
                                            "ReplaceTeam" => $exploded[4],
                                            "ReplaceUnit" => $exploded[2],
                                            "replaceImgWith" => $exploded[6] ?? null,
                                            "ReplaceImg" => $exploded[5] ?? null,
                                            "replaceLimitFromString" => $exploded[1]  // Store P-format or numeric limit
                                        ]);
                                    } else {
                                        $platoonCardMod[$platoonIndex]["attachment"] = $exploded[2];
                                        $attachmentsInForce[] = createAttachment($exploded, $platoonIndex, $cardRowPlatoon);
                                        
                                    }
                                    break;
                            }
                        }

                        if ($cardRowPlatoon["replacedText"] == "After") {
                            $platoonsInForce[$platoonIndex]["title"] = $platoonsInForce[$platoonIndex]["title"] . $cardRowPlatoon["replaceWith"];
                        } elseif (($cardRowPlatoon["replacedText"] == "") && ($cardRowPlatoon["replaceWith"] != "")) {
                            $platoonsInForce[$platoonIndex]["title"] = trim($cardRowPlatoon["replaceWith"] . " " . ($platoonsInForce[$platoonIndex]["title"]??""));
                            //$platoonCardMod[$platoonIndex]["title"] = $platoonCardMod[$platoonIndex]["title"]??"" . $cardRowPlatoon["replaceWith"];
                        } elseif ($cardRowPlatoon["replacedText"] != "") {
                            $platoonsInForce[$platoonIndex]["title"] = str_replace($cardRowPlatoon["replacedText"] , $cardRowPlatoon["replaceWith"], $platoonsInForce[$platoonIndex]["title"]??"");
                        }
                        if (($cardRowPlatoon["title"] != "")) {
                            $platoonCardMod[$platoonIndex]["title"] .= trim(($platoonCardMod[$platoonIndex]["title"]==""?"":" ").(($platoonCardMod[$platoonIndex]["title"]==$cardRowPlatoon["title"])||(is_numeric(strpos($platoonCardMod[$platoonIndex]["title"],$cardRowPlatoon["title"])))?"":$cardRowPlatoon["title"]));
                        }
                        if (($formationCardTitle == "")&&($cardRowPlatoon["title"] != "")&&$platoonCardMod[$platoonIndex]["title"]=="") {
                            $platoonCardMod[$platoonIndex]["title"] = $cardRowPlatoon["title"];
                        }
                        if ((isset($boxRow["addCard"])&& $boxRow["addCard"]!="")&&($boxRow["addCard"] == $cardRowPlatoon["code"])) {
                            $platoonCardMod[$platoonIndex]=$cardRowPlatoon;
                            $CardsInList[] = $cardRowPlatoon;
                        }
                        if (!isset($platoonCardMod[$platoonIndex])){
                            $platoonCardMod[$platoonIndex] = $cardRowPlatoon;
                        }
                        if (!isset($platoonCardChange[$platoonIndex]["html"])) {
                            $platoonCardChange[$platoonIndex]["html"] ="";
                        }
                        if (strlen($query[$currentBoxInFormation . "Card" . $cardIndex])>6) {
                            $thisCost = roundAwayFromZero((isset($cardRowPlatoon["dynamicPoints"])&&$cardRowPlatoon["dynamicPoints"]!=""?$cardRowPlatoon["dynamicPoints"]:$cardRowPlatoon["cost"]) * ($cardRowPlatoon["pricePerTeam"]!=0?$cardRowPlatoon["pricePerTeam"]:1)  * (int)substr($query[$currentBoxInFormation . "Card" . $cardIndex],6,1));
                        } else {
                            $thisCost = calculatePlatoonCost($cardRowPlatoon, $boxRow);
                        }
                        $cardNameTargetSplit = explode(":", $cardRowPlatoon["card"]);
                        $platoonCardChange[$platoonIndex]["html"] .= ((!is_numeric(strpos($platoonCardChange[$platoonIndex]["html"],$cardNameTargetSplit[0])))?"<img src='img/cardSmall.svg'>{$cardNameTargetSplit[0]} " :""). ($multiselect !=""?"(" . substr($cardRowPlatoon["multiSelect"],2) . " {$multiselect} selected ({$thisCost}p))<br>":"({$thisCost}p)<br>") ;
                        $cardRowPlatoon["thisCost"] = $thisCost;
                        $CardsInList[] = $cardRowPlatoon;
                    }
                }
            }
        }
    }
    if_mysqli_reset($platoonCards);
}

function printFormationCardsHTML($formationCards, $formationCardTitle, $formationNr, $platoonIndex, $currentBoxNr, &$platoonCardMod, $boxRow, $configRow, $query, &$CardsInList, &$platoonsInForce, &$attachmentsInForce) {
    static $printedFormationCards = []; // $platoonIndex counts over the whole force, not per formation
    $formationCard = [];
    $formationCardHTML ="";
    
    $queryKey = "{$formationNr}-{$currentBoxNr}-Card";
    if (isset($formationCards)&&query_exists($formationCards)&&
     (isset($boxRow["addCard"])||!empty($formationCardTitle[$formationNr]))||
     (!empty($query[$queryKey]))) {
        foreach($formationCards as $formCardRow) {

            $evalForSupport = ($formCardRow["code"]!=="")&&isset($query[$queryKey])&&($query[$queryKey]==$formCardRow["code"])&&(is_numeric(strpos($boxRow["formation"],$formCardRow["formation"])));
            $evalForFormation = isset($formCardRow["title"])&&(($formationCardTitle[$formationNr]??"nn") == (isset($formCardRow["title"])?trim($formCardRow["title"]):"na"))&&(is_numeric(strpos($boxRow["formation"],$formCardRow["formation"])));
//command card platoon
            $evalForCcdPlatoon = ($formCardRow["code"]!=="")&&(isset($boxRow["addCard"])&&$boxRow["addCard"] == $formCardRow["code"]);
            if (($evalForFormation||$evalForSupport)&&($usedFormation[$formCardRow["code"] . "|" . $formCardRow["platoonTypes"]] ??= $formCardRow["formation"]) !== $formCardRow["formation"]) {
                continue; // the same card row of another formation
            }
            $thisCost = calculateCost($formCardRow, $boxRow);

            if (isset($boxRow["addCard"])&&($boxRow["addCard"] == $formCardRow["code"])) {
                $formationCard[] = "<img src='img/cardSmall.svg'>{$formCardRow["card"]} ({$thisCost}p)<br>";
                updateNonEmptyPlatoonCardMod($platoonCardMod, $platoonIndex, $formCardRow);
                $CardsInList[] = $formCardRow;
                $platoonsInForce[$platoonIndex]["title"] = empty($platoonsInForce[$platoonIndex]["title"])?$formCardRow["card"]:$platoonsInForce[$platoonIndex]["title"];
            }
            if (($evalForFormation)&&($formCardRow["platoonTypes"]=="Attachment")) {
                $platoonCardMod[$platoonIndex]["attachment"]=$formCardRow;
                foreach ($attachmentsInForce as $value) {
                    if ($value["platoonIndex"] == $platoonIndex) {
                        $cardNameTargetSplit = explode(":", $formCardRow["card"]);
                        $formationCard[] = "<img src='img/cardSmall.svg'>{$cardNameTargetSplit[0]} ({$thisCost}p)".(isset($cardNameTargetSplit[1])? ": {$cardNameTargetSplit[1]}":"")."<br>";
                        $CardsInList[] = $formCardRow;
                    }
                }
            }
            // support boxes have no card of their own, they get the title of formation 1
            $printedKey = (isset($query["{$formationNr}-Card"])?$formationNr:1) . "|" . $formCardRow["code"];
            $firstInFormation = !isset($printedFormationCards[$printedKey]);
            if ($evalForFormation&&$formCardRow["platoonTypes"]=="Formation"&&$firstInFormation) {
                $formCardRow["thisCost"] = $formCardRow["cost"]; 
            }
            // the builder charges a card without platoonTypes only when it is the selected one
            $evalForAnyType = $evalForFormation&&empty($formCardRow["platoonTypes"])&&$formCardRow["code"]==($query["{$formationNr}-Card"]??"");
            if  (($evalForCcdPlatoon||$evalForSupport||$evalForFormation)&&($formCardRow["platoonTypes"]==$boxRow["box_type"])||$evalForAnyType) {
                $cardNameTargetSplit = explode(":", $formCardRow["card"]);
                $formationCard[] = "<img src='img/cardSmall.svg'>{$cardNameTargetSplit[0]} ({$thisCost}p)".(isset($cardNameTargetSplit[1])? ": {$cardNameTargetSplit[1]}":($evalForAnyType?"":": {$formCardRow["platoonTypes"]}"))."<br>";
                //$platoonCardMod[$platoonIndex]["title"] .= ((is_numeric(strpos($platoonCardMod[$platoonIndex]["title"] . $platoonsInForce[$platoonIndex]["title"],$formCardRow["title"])))?"":$formCardRow["title"]);
                updateNonEmptyPlatoonCardMod($platoonCardMod, $platoonIndex, $formCardRow);
                $CardsInList[] = $formCardRow;
            }

            elseif (($evalForSupport||$evalForCcdPlatoon||$evalForFormation)&&($formCardRow["platoonTypes"]=="Formation"||($formCardRow["platoonTypes"]=="All"))) {
                $cardNameTargetSplit = explode(":", $formCardRow["card"]);
                if (!($formCardRow["platoonTypes"]=="Formation")||$firstInFormation) {
                    $printedFormationCards[$printedKey] = true;
                    $formationCard[] = "<img src='img/cardSmall.svg'>{$cardNameTargetSplit[0]} ({$thisCost}p) for {$formCardRow["platoonTypes"]}".(isset($cardNameTargetSplit[1])? " for {$cardNameTargetSplit[1]}":"")."<br>";
                }
                
                $platoonCardMod[$platoonIndex]["motivationReplaceAll"] = !empty($platoonCardMod[$platoonIndex]["motivation"]) ? $platoonCardMod[$platoonIndex]["motivation"] : null;
                $platoonCardMod[$platoonIndex]["skillReplaceAll"] = !empty($platoonCardMod[$platoonIndex]["skill"])? $platoonCardMod[$platoonIndex]["skill"] : null;
    
                updateNonEmptyPlatoonCardMod($platoonCardMod, $platoonIndex, $formCardRow);
                $CardsInList[] = $formCardRow;
            }
        }
    }
if ($formationCards instanceof mysqli_result) {
    mysqli_data_seek($formationCards ,0);
}

    $formationCard = array_unique($formationCard);
    foreach ($formationCard as $key => $value) {
        $formationCardHTML .= $value ;
    }
    return $formationCardHTML;
}


// Helper function to apply replacements to an attribute based on card modifications
function applyAttributeReplacement($attribute, $cardMod, &$attributeValue) {
    $cardSmall = false;
    $properAttribute = ucwords($attribute);
    // Replace "All" attribute if present and no warrior modification
    if (!empty($cardMod["{$attribute}ReplaceAll"]) && empty($cardMod["Warrior"])) {
        $cardSmall = true;
        $attributeValue = str_replace("!", "|", $cardMod["{$attribute}ReplaceAll"]);
    }
    // Specific replacement if available and no warrior modification
    elseif (!empty($cardMod["replace{$properAttribute}"]) && empty($cardMod["Warrior"])) {
        $oldParts = explode("/", $cardMod["replace{$properAttribute}"], 7);
        $newParts = explode("/", $cardMod[$attribute], 7);

        foreach ($oldParts as $key => $oldPart) {
            $attributeValue = str_replace("!", "|", str_replace($oldPart, $newParts[$key] ?? '', $attributeValue));
        }
        $cardSmall = true;
    }
    // Direct replacement if specific attribute is present
    elseif (!empty($cardMod[$attribute])) {
        $cardSmall = true;
        $attributeValue = str_replace("!", "|", $cardMod[$attribute]);
    }

    return $cardSmall;
}
function processPlatoonStats($row, $platoonIndex, $platoonSoftStats, $platoonCardMod) {
    $row['platoonIndex'] = $platoonIndex;
    $motivationValue = $skillValue = $ishitonValue = '';

    // Find matching platoon stats and apply replacements
    foreach ($platoonSoftStats as $platoonSoftStatRow) {
        if ($row['platoon'] === $platoonSoftStatRow["code"] && $platoonSoftStatRow["TACTICAL"] != "") {
            $motivationValue = $platoonSoftStatRow["MOTIVATION"]??"";
            $skillValue = $platoonSoftStatRow["SKILL"]??"";
            $ishitonValue = $platoonSoftStatRow["IS_HIT_ON"]??"";
            $cardMod = $platoonCardMod[$platoonIndex] ?? null;

            // Apply replacements for each attribute
            applyAttributeReplacement("motivation", $cardMod, $motivationValue);
            applyAttributeReplacement("skill", $cardMod, $skillValue);
            applyAttributeReplacement("isHitOn", $cardMod, $ishitonValue);
            break;
        }
    }

    // Generate MSI display content
    $msi = "
    <div class='MSI'>
        <div>
            {$motivationValue[0]}-{$skillValue[0]}-{$ishitonValue[0]}
        </div>
    </div>";

    return $msi;
}
function processPlatoonAttribute($attribute, $platoonRow, $platoonSoftStatRow, $platoonCardMod) {
    $attributeValue = $platoonSoftStatRow[strtoupper($attribute)]; 
    $cardSmall = false;
    $platoonIndex = $platoonRow['platoonIndex']??"";
    $cardMod = $platoonCardMod[$platoonIndex]??null;
    if (!isset($platoonRow["attachment"])) {
        // Non-attachment rows: apply top-level card modifications
        $cardSmall = applyAttributeReplacement($attribute, $cardMod, $attributeValue);

    } else {
        // Attachment rows: apply parent platoon card modifications first,
        // then apply attachment-specific modifications so they can override.
        if (!empty($cardMod)) {
            $cardSmall = applyAttributeReplacement($attribute, $cardMod, $attributeValue) || $cardSmall;
        }
        if (!empty($cardMod["attachment"])) {
            $cardSmall = applyAttributeReplacement($attribute, $cardMod["attachment"], $attributeValue) || $cardSmall;
        }
    }

    // Wrap with small card icon if cardSmall is true
    if ($cardSmall) {
        $attributeValue = "<div class='floatingImg'><img src='img/cardSmall.svg'></div>" . $attributeValue;
    }

    return $attributeValue;
}

function printPointsAndIsHitOnHTML($platoonSoftStats, $boxRow, $platoonCardMod, $platoonIndex) {

// -------- ishiton ----------
    foreach ($platoonSoftStats as $row2) {
        if ( $row2["code"] === $boxRow["platoon"]) {
            if ($platoonCardMod[$platoonIndex]['isHitOn']<>"") {
                $boxAllHTML .=  " <img src='img/cardSmall.svg'>"; 
                $platoonIsHitOn = $platoonCardMod[$platoonIndex]['isHitOn'];
            } else {
                $platoonIsHitOn = $row2["IS_HIT_ON"];
            }
            $boxAllHTML .= "
            <div class='IsHitOn'>
              <div>
                " . $platoonIsHitOn . "
              </div>
            </div>";
        }
    }
    if_mysqli_reset($platoonSoftStats); 
    return $boxAllHTML;
}