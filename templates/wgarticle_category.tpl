<{include file='db:wgarticle_header.tpl' }>

<{if $categoryCount|default:0 > 0}>
    <div class='table-responsive'>
        <table class='table'>
            <thead>
                <tr class='head'>
                    <th><{$smarty.const._MD_WGARTICLE_CATEGORY_TITLE}></th>
                </tr>
            </thead>
            <tbody>
                <{foreach item=category from=$category_list name=category}>
                    <tr>
                        <td>
                            <div class='panel wgarticle-panel'>
                                <{include file='db:wgarticle_category_item.tpl' category=$category}>
                            </div>
                        </td>
                    </tr>
                <{/foreach}>
            </tbody>
            <tfoot><tr><td>&nbsp;</td></tr></tfoot>
        </table>
    </div>
    <{if $pagenav_cat|default:''}>
        <div class="xo-pagenav floatright"><{$pagenav_cat}></div>
        <div class="clear spacer"></div>
    <{/if}>
<{/if}>

<{if $form|default:''}>
    <{$form|default:false}>
<{/if}>

<{if $error|default:''}>
    <{$error|default:false}>
<{/if}>

<{include file='db:wgarticle_footer.tpl' }>
