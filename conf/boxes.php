<?php

/**
 * Default box configuration of the "monobook" DokuWiki template
 *
 *
 * LICENSE: This file is open source software (OSS) and may be copied under
 *          certain conditions. See COPYING file for details or try to contact
 *          the author(s) of this file in doubt.
 *
 * @license GPLv2 (http://www.gnu.org/licenses/gpl2.html)
 * @author foundata <office@foundata.com>
 * @link https://www.dokuwiki.org/template:monobook
 * @link https://www.dokuwiki.org/devel:configuration
 */



/******************************************************************************
 ********************************  ATTENTION  *********************************
         DO NOT MODIFY THIS FILE, IT WILL NOT BE PRESERVED ON UPDATES!
 ******************************************************************************
  If you want to add some own boxes, have a look at the README of this
  template and "/user/boxes.php". You have been warned!
 *****************************************************************************/


//check if we are running within the DokuWiki environment
if (!defined("DOKU_INC")){
    die();
}


//note: The boxes will be rendered in the order they were defined. Means:
//      first box will be rendered first, last box will be rendered at last.


//hide boxes for anonymous clients (closed wiki)?
if (empty($conf["useacl"]) || //are there any users?
    $loginname !== "" || //user is logged in?
    !tpl_getConf("monobook_closedwiki")){

    $transplugin = plugin_load('helper', 'translation');

    //navigation
    if (tpl_getConf("monobook_navigation")){
        //headline
        $_monobook_boxes["p-x-navigation"]["headline"] = $lang["monobook_bar_navigation"];

        $nav_location = tpl_getConf("monobook_navigation_location");
        if (!empty($transplugin) && tpl_getConf("monobook_navigation_translate")) {
            $language = $transplugin->getLangPart($ID);
            if ($language !== '') {
                $nav_location .= '_' . $language;
            }
        }
        $nav_location = _monobook_navigationPage($nav_location, $ID);

        //content
        if (empty($conf["useacl"]) ||
            auth_quickaclcheck($nav_location) >= AUTH_READ){ //current user got access?
            //get the rendered content of the defined wiki article to use as custom navigation
            $interim = tpl_include_page($nav_location, false);
            if ($interim === "" ||
                $interim === false){
                //creation/edit link if the defined page got no content
                $_monobook_boxes["p-x-navigation"]["xhtml"] = "[&#160;".html_wikilink(':' . $nav_location, $lang['monobook_fillplaceholder'] . " ($nav_location)")."&#160;]<br />";
            }else{
                //the rendered page content
                $_monobook_boxes["p-x-navigation"]["xhtml"] = $interim;
            }
        }
        unset($nav_location);
    }

    //table of contents (TOC) - show outside the article? (this is a dirty hack but often requested)
    if (tpl_getConf("monobook_toc_position") === "sidebar"){
        //check if the current page got a TOC
        $toc = tpl_toc(true);
        if (!empty($toc)) {
            //headline
            $_monobook_boxes["p-toc"]["headline"] = $lang["toc"]; //language comes from DokuWiki core

            //content
            $_monobook_boxes["p-toc"]["xhtml"]    = //get rid of some styles and the embedded headline
                                                    str_replace(//search
                                                                array(//old TOC, until 2012-01-25
                                                                      "<div class=\"tocheader toctoggle\" id=\"toc__header\">".$lang["toc"]."</div>", //language comes from DokuWiki core
                                                                      " class=\"toc\"",
                                                                      " id=\"toc__inside\"",
                                                                      //new TOC, since 2012-09-10
                                                                      " id=\"dw__toc\"",
                                                                      "<h3 class=\"toggle\">".$lang["toc"]."</h3>"), //language comes from DokuWiki core
                                                                //replace
                                                                "",
                                                                //haystack
                                                                $toc);
        }
        unset($toc);
    }

    //search
    if (tpl_getConf("monobook_search") &&
        actionOK("search")){ //check if action is disabled
        //headline
        $_monobook_boxes["p-search"]["headline"] = $lang["monobook_bar_search"];

        // Keep Go separate from full-text search and expose the QuickSearch event.
        $searchForm = new \dokuwiki\Form\Form([
            'action' => wl(), 'method' => 'get', 'role' => 'search',
            'id' => 'dw__search', 'name' => 'dw__search', 'class' => 'search',
        ], true);
        $searchForm->setHiddenField('do', 'search');
        $searchForm->setHiddenField('id', $ID);
        $searchForm->addTextInput('q')
            ->id('qsearch__in')
            ->attr('accesskey', 'f')
            ->val($ACT === 'search' ? $QUERY : '')
            ->useInput(false);
        $searchForm->addTag('input')->attrs([
            'type' => 'button', 'class' => 'searchButton', 'id' => 'searchGoButton',
            'value' => $lang['monobook_btn_go'],
            'onclick' => 'document.location.href=' . json_encode(DOKU_BASE . DOKU_SCRIPT . '?id=') .
                '+encodeURIComponent(this.form.elements.q.value);',
        ]);
        $searchForm->addHTML('&#160;');
        $searchForm->addTag('input')->attrs([
            'type' => 'submit', 'name' => 'fulltext', 'class' => 'searchButton',
            'value' => $lang['monobook_btn_search'],
        ]);
        $_monobook_boxes['p-search']['xhtml'] = $searchForm->toHTML('QuickSearch');
    }

    //toolbox
    if (tpl_getConf("monobook_toolbox")){
        //headline
        $_monobook_boxes["p-tb"]["headline"] = $lang["monobook_bar_toolbox"];

        //content
        if (tpl_getConf("monobook_toolbox_default")){
            //define default, predefined toolbox
            $_monobook_boxes["p-tb"]["xhtml"] =  "        <ul>\n";
            foreach ($pageItems as $item) {
                if ($item->getType() === 'backlink') {
                    $_monobook_boxes["p-tb"]["xhtml"] .= '<li id="tb-whatlinkshere" class="backlink">' . $item->asHtmlLink(false, false) . '</li>';
                }
            }
            $siteIds = ['recent' => 'tb-recent', 'media' => 'tb-upload', 'index' => 'tb-special'];
            foreach ((new \dokuwiki\Menu\SiteMenu())->getItems() as $item) {
                $type = $item->getType();
                $id = $siteIds[$type] ?? 'tool-' . $type;
                $_monobook_boxes["p-tb"]["xhtml"] .= '<li id="' . hsc($id) . '" class="' . hsc($type) . '">' .
                    $item->asHtmlLink(false, false) . '</li>';
            }
            //add link to a printable version? this is not needed in every case (and
            //therefore configurable) cause the print stylesheets are used automatically
            //by common browsers if the user wants to print. but often users are
            //searching for a print version instead of using the browser's printing
            //preview...
            if (tpl_getConf("monobook_toolbox_default_print")){
                $_monobook_boxes["p-tb"]["xhtml"] .= "          <li id=\"tb-print\"><a href=\"".wl(cleanID(getId()), array("rev" =>(int)$rev, "mddo" => "print"))."\" rel=\"nofollow\">".hsc($lang["monobook_toolbxdef_print"])."</a></li>\n";
            }
            $_monobook_boxes["p-tb"]["xhtml"] .= "          <li id=\"tb-permanent\"><a href=\"".wl(cleanID(getId()), array("rev" =>(int)$rev))."\" rel=\"nofollow\">".hsc($lang["monobook_toolboxdef_permanent"])."</a></li>\n"
                                                ."          <li id=\"tb-cite\"><a href=\"".wl(cleanID(getId()), array("rev" =>(int)$rev, "mddo" => "cite"))."\" rel=\"nofollow\">".hsc($lang["monobook_toolboxdef_cite"])."</a></li>\n"
                                                ."        </ul>";
        }else{
            //we have to use a custom toolbox
            $toolbox_location = cleanID(tpl_getConf("monobook_toolbox_location"));
            if (empty($conf["useacl"]) ||
                auth_quickaclcheck($toolbox_location) >= AUTH_READ){ //current user got access?
                //get the rendered content of the defined wiki article to use as
                //custom toolbox
                $interim = tpl_include_page($toolbox_location, false);
                if ($interim === "" ||
                    $interim === false){
                    //add creation/edit link if the defined page got no content
                    $_monobook_boxes["p-tb"]["xhtml"] =  "<li>[&#160;".html_wikilink(':' . $toolbox_location, $lang['monobook_fillplaceholder'] . " ($toolbox_location)")."&#160;]<br /></li>";
                }else{
                    //add the rendered page content
                    $_monobook_boxes["p-tb"]["xhtml"] =  $interim."\n";
                }
            }else{
                //we are not allowed to show the content of the defined wiki
                //article to use as custom sitenotice.
                //$_monobook_boxes["p-tb"]["xhtml"] = hsc($lang["monobook_accessdenied"])." (".$toolbox_location.")";
            }
        }
    }

    //Languages/translations provided by Andreas Gohr's translation plugin,
    //see <https://www.dokuwiki.org/plugin:translation>
    if (!empty($transplugin) &&
        is_object($transplugin)){
        $_monobook_boxes["p-lang"]["headline"] = $lang["monobook_bar_inotherlanguages"];
        $_monobook_boxes["p-lang"]["xhtml"]    = $transplugin->showTranslations();
    }

    //QR Code of current page's URL (powered by <https://goqr.me/api/>)
    if (tpl_getConf("monobook_qrcodebox")){
        //headline
        $_monobook_boxes["p-qrcode"]["headline"] = $lang["monobook_qrcodebox"];

        //content
        $_monobook_boxes["p-qrcode"]["xhtml"] = "        <span id=\"t-qrcode\">".((cleanID(getID()) === "start") ? "<a href=\"https://".(($conf["lang"] !== "de") ? "goqr.me" : "goqr.me/de")."/\" target=\"_blank\" rel=\"nofollow\">" : "")."<img src=\"https://api.qrserver.com/v1/create-qr-code/?data=".urlencode(wl(cleanID(getId()), false, true, "&"))."&#38;size=130x130&#38;margin=0\" alt=\"".hsc($lang["monobook_qrcodebox_qrcode"])." ".tpl_pagetitle(null, true)." (".hsc($lang["monobook_qrcodebox_genforcurrentpage"]).")\" title=\"".hsc($lang["monobook_qrcodebox_urlofcurrentpage"])."\" />".((cleanID(getID()) === "start") ? "</a>" : "")."</span>";
    }

}else{

    //headline
    $_monobook_boxes["p-login"]["headline"] = $lang["btn_login"];
    $_monobook_boxes["p-login"]["xhtml"] =  "      <ul>\n"
                                           ."        <li id=\"t-login\"><a href=\"".wl(cleanID(getId()), array("do" => "login"))."\" rel=\"nofollow\">".hsc($lang["btn_login"])."</a></li>\n" //language comes from DokuWiki core
                                           ."      </ul>";

}


/******************************************************************************
 ********************************  ATTENTION  *********************************
         DO NOT MODIFY THIS FILE, IT WILL NOT BE PRESERVED ON UPDATES!
 ******************************************************************************
  If you want to add some own boxes, have a look at the README of this
  template and "/user/boxes.php". You have been warned!
 *****************************************************************************/
