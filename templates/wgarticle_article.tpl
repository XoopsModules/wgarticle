<{include file='db:wgarticle_header.tpl' }>

<{if $articleCount|default:0 > 0}>
    <div class='table-responsive'>
        <table class='table'>
            <thead>
                <tr class='head'>
                    <th><{$smarty.const._MD_WGARTICLE_ARTICLE_TITLE}></th>
                </tr>
            </thead>
            <tbody>
                <{foreach item=article from=$article_list name=article}>
                    <tr>
                        <td>
                            <div class='panel wgarticle-panel'>
                                <{include file='db:wgarticle_article_item.tpl' article=$article}>
                            </div>
                        </td>
                    </tr>
                <{/foreach}>
            </tbody>
            <tfoot><tr><td>&nbsp;</td></tr></tfoot>
        </table>
    </div>
    <{if $pagenav_art|default:''}>
        <div class="xo-pagenav floatright"><{$pagenav_art}></div>
        <div class="clear spacer"></div>
    <{/if}>
<{else}>
    <h2><{$smarty.const._MD_WGARTICLE_INDEX_THEREARE_NO_ARTICLES}></h2>
<{/if}>
<{if $form|default:''}>
    <{$form|default:false}>
<{/if}>
<{if $error|default:''}>
    <{$error|default:false}>
<{/if}>

<{include file='db:wgarticle_footer.tpl' }>
