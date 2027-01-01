<?php

/**
 * Default tab configuration of the "monobook" DokuWiki template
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
  If you want to add some own tabs, have a look at the README of this template
  and "/user/tabs.php". You have been warned!
 *****************************************************************************/


//check if we are running within the DokuWiki environment
if (!defined("DOKU_INC")){
    die();
}


//note: The tabs will be rendered in the order they were defined. Means: first
//      tab will be rendered first, last tab will be rendered at last.


//article tab
//ATTENTION: "ca-nstab-main" is used as css id selector!
if (substr(getID(), 0, strlen("wiki:user:")) !== "wiki:user:"){
    $_monobook_tabs["ca-nstab-main"]["text"] = $lang["monobook_tab_article"];
}else{
    $_monobook_tabs["ca-nstab-main"]["text"] = $lang["monobook_tab_userpage"];
}
$_monobook_tabs["ca-nstab-main"]["accesskey"] = "V";
if ($monobook_context !== "discuss"){ //$monobook_context was defined within main.php
    $_monobook_tabs["ca-nstab-main"]["wiki"]  = ":".getID();
    $_monobook_tabs["ca-nstab-main"]["class"] = "selected";
}else{
    $_monobook_tabs["ca-nstab-main"]["wiki"]  = ":".substr(getID(), strlen(tpl_getConf("monobook_discuss_ns"))-1);
}


//hide some tabs for anonymous clients (closed wiki)?
if (empty($conf["useacl"]) || //are there any users?
    $loginname !== "" || //user is logged in?
    !tpl_getConf("monobook_closedwiki")){

    //discussion tab
    //ATTENTION: "ca-talk" is used as css id selector!
    if (tpl_getConf("monobook_discuss")){
        $_monobook_tabs["ca-talk"]["text"] = $lang["monobook_tab_discussion"];
        if ($monobook_context === "discuss"){ //$monobook_context was defined within main.php
            $_monobook_tabs["ca-talk"]["wiki"]  = ":".getID();
            $_monobook_tabs["ca-talk"]["class"] = "selected";
        }else{
            $_monobook_tabs["ca-talk"]["wiki"] = tpl_getConf("monobook_discuss_ns").getID();
        }
    }


    // Keep the existing tab IDs so user/tabs.php can still override them.
    $tabIds = [
        'edit' => 'ca-edit', 'create' => 'ca-edit', 'source' => 'ca-edit',
        'draft' => 'ca-edit', 'show' => 'ca-edit', 'revs' => 'ca-history',
        'subscribe' => 'ca-watch', 'export_pdf' => 'tab-export-pdf',
        'export_odt' => 'tab-export-odt',
    ];
    // PDF export uses saved content, even when the editor has unsaved changes.
    $showPdf = $ACT === 'show' && $monobook_action === 'article'
        && !empty($INFO['exists']) && actionOK('export_pdf');
    $pageItems = require DOKU_TPLINC . 'inc_pagemenu.php';
    foreach ($pageItems as $index => $item) {
        $type = $item->getType();
        if (in_array($type, ['backlink', 'top'], true)) continue;
        if ($type === 'export_pdf' && !$showPdf) continue;

        $id = $tabIds[$type] ?? 'ca-tool-' . $index;
        // As in DokuWiki's getListItems(), the type belongs on the list item.
        // Plugins bind clicks there, so adding it to the link too can fire them twice.
        $attributes = $item->getLinkAttributes(false);
        // Librarian and Mort omit the revision when Edit becomes Show source.
        if ($type === 'source' && !empty($REV) && $item instanceof \dokuwiki\Menu\Item\Edit) {
            $attributes['href'] = wl($ID, $item->getParams() + ['rev' => $REV], false, '&');
        }
        $nofollow = ($attributes['rel'] ?? '') === 'nofollow';
        if ($nofollow) unset($attributes['rel']);
        $_monobook_tabs[$id] = [
            'menuType' => $type,
            'text' => $item->getLabel(),
            'href' => $attributes['href'],
            'accesskey' => $attributes['accesskey'] ?? '',
            'nofollow' => $nofollow,
            'attributes' => array_diff_key($attributes, ['href' => true, 'accesskey' => true]),
        ];
        if ($ACT === ($item->getParams()['do'] ?? null) || ($type === 'show' && $ACT === 'edit')) {
            $_monobook_tabs[$id]['class'] = 'selected';
        }
    }

    // Only legacy html2pdf needs a fallback when dw2pdf is absent.
    $plugins = plugin_list();
    if ($showPdf && !isset($_monobook_tabs['tab-export-pdf']) &&
        in_array('html2pdf', $plugins, true) && !in_array('dw2pdf', $plugins, true)) {
        $pdfParams = ['do' => 'export_pdf'];
        if (!empty($DATE_AT)) {
            $pdfParams['at'] = $DATE_AT;
        } elseif (!empty($REV)) {
            $pdfParams['rev'] = $REV;
        }
        $_monobook_tabs['tab-export-pdf'] = [
            'menuType' => 'export_pdf',
            'text' => $lang['monobook_tab_exportpdf'],
            'href' => wl($ID, $pdfParams, false, '&'),
            'nofollow' => true,
        ];
    }

}


/******************************************************************************
 ********************************  ATTENTION  *********************************
         DO NOT MODIFY THIS FILE, IT WILL NOT BE PRESERVED ON UPDATES!
 ******************************************************************************
  If you want to add some own tabs, have a look at the README of this template
  and "/user/tabs.php". You have been warned!
 *****************************************************************************/

