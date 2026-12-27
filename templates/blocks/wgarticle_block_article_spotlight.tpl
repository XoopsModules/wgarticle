<table class='table table-responsive'>
    <thead>
        <tr class='head'>
            <th>&nbsp;</th>
            <th class='center'><{$smarty.const._MB_WGARTICLE_ART_TITLE}></th>
            <th class='center'><{$smarty.const._MB_WGARTICLE_ART_SLUG}></th>
            <th class='center'><{$smarty.const._MB_WGARTICLE_ART_BODY}></th>
            <th>&nbsp;</th>
        </tr>
    </thead>
    <{if $block|default:0|count > 0}>
    <tbody>
        <{foreach item=article from=$block}>
        <tr class='<{cycle values="odd, even"}>'>
            <td class='center'><{$article.id|default:false}></td>
            <td class='center'><{$article.title|default:false}></td>
            <td class='center'><{$article.slug|default:false}></td>
            <td class='center'><{$article.body_short|default:false}></td>
            <td class='center'><a href='<{$wgarticle_url|default:false}>/article.php?op=show&amp;article=<{$article.slug|default:false}>' title='<{$smarty.const._MB_WGARTICLE_ARTICLE_GOTO}>'><{$smarty.const._MB_WGARTICLE_ARTICLE_GOTO}></a></td>
        </tr>
        <{/foreach}>
    </tbody>
    <{/if}>
    <tfoot><tr><td>&nbsp;</td></tr></tfoot>
</table>
