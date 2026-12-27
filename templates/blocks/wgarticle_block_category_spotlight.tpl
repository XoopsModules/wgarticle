<table class='table table-responsive'>
    <thead>
        <tr class='head'>
            <th>&nbsp;</th>
            <th class='center'><{$smarty.const._MB_WGARTICLE_CAT_NAME}></th>
            <th class='center'><{$smarty.const._MB_WGARTICLE_CAT_SLUG}></th>
            <th>&nbsp;</th>
        </tr>
    </thead>
    <{if $block|default:0|count > 0}>
    <tbody>
        <{foreach item=category from=$block}>
        <tr class='<{cycle values="odd, even"}>'>
            <td class='center'><{$category.id|default:false}></td>
            <td class='center'><{$category.name|default:false}></td>
            <td class='center'><{$category.slug|default:false}></td>
            <td class='center'><a href='<{$wgarticle_url|default:false}>/category.php?op=show&amp;category=<{$category.slug|default:false}>' title='<{$smarty.const._MB_WGARTICLE_CATEGORY_GOTO}>'><{$smarty.const._MB_WGARTICLE_CATEGORY_GOTO}></a></td>
        </tr>
        <{/foreach}>
    </tbody>
    <{/if}>
    <tfoot><tr><td>&nbsp;</td></tr></tfoot>
</table>
