<!-- Header -->
<{include file='db:wgarticle_header.tpl' }>

<table class='table table-bordered'>
    <thead>
        <tr class='head'>
            <th class="center"><{$smarty.const._MD_WGARTICLE_ARTICLE_ID}></th>
            <th class="center"><{$smarty.const._MD_WGARTICLE_ARTICLE_TITLE}></th>
            <th class="center"><{$smarty.const._MD_WGARTICLE_ARTICLE_BODY}></th>
            <th class="center"><{$smarty.const._MD_WGARTICLE_ARTICLE_IMAGE}></th>
        </tr>
    </thead>
    <tbody>
        <{foreach item=article from=$article_list}>
        <tr class='<{cycle values='odd, even'}>'>
            <td class='center'><{$article.id|default:false}></td>
            <td class='center'><{$article.title|default:false}></td>
            <td class='center'><{$article.body_short|default:false}></td>
            <td class='center'><img src="<{$wgarticle_upload_url|default:false}>/images/article/<{$article.image|default:false}>" alt="article" style="max-width:100px" ></td>
        </tr>
        <{/foreach}>
    </tbody>
</table>
<!-- Footer -->
<{include file='db:wgarticle_footer.tpl' }>
