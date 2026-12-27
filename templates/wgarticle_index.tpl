<{include file='db:wgarticle_header.tpl' }>

<!-- Start index list -->
<{if $use_categories|default:false}>
    <table>
        <thead>
            <tr class='center'>
                <th><{$smarty.const._MD_WGARTICLE_TITLE}>  -  <{$smarty.const._MD_WGARTICLE_DESC}></th>
            </tr>
        </thead>
        <tbody>
            <tr class='center'>
                <td class='bold pad5'>
                    <ul class='menu text-center'>
                        <li><a href='<{$wgarticle_url}>'><{$smarty.const._MD_WGARTICLE_INDEX}></a></li>
                        <li><a href='<{$wgarticle_url}>/category.php'><{$smarty.const._MD_WGARTICLE_CATEGORY}></a></li>
                        <li><a href='<{$wgarticle_url}>/article.php'><{$smarty.const._MD_WGARTICLE_ARTICLE}></a></li>
                    </ul>
                </td>
            </tr>
        </tbody>
        <tfoot></tfoot>
    </table>
<{/if}>
<!-- End index list -->

<{if $use_categories|default:false && $show_cat_index|default:false}>
    <{if $categoryCount|default:0 > 0}>
        <div class='wgarticle-linetitle'><{$smarty.const._MD_WGARTICLE_INDEX_LATEST_CATEGORIES}></div>
        <!-- Start show new category in index -->
        <table class='table'>
            <!-- Start new link loop -->
            <{foreach item=category from=$category_list name=category}>
                <tr>
                    <td class='top center'>
                        <{include file='db:wgarticle_category_list.tpl' category=$category}>
                    </td>
                </tr>
            <{/foreach}>
            <!-- End new link loop -->
        </table>
        <{if $pagenav_cat|default:''}>
            <div class="xo-pagenav floatright"><{$pagenav_cat}></div>
            <div class="clear spacer"></div>
        <{/if}>
    <{else}>
        <h2><{$smarty.const._MD_WGARTICLE_INDEX_THEREARE_NO_CATEGORIES}></h2>
    <{/if}>
<{/if}>

<{if $articleCount|default:0 > 0}>
    <div class='wgarticle-linetitle'><{$smarty.const._MD_WGARTICLE_INDEX_LATEST_ARTICLES}></div>
    <!-- Start show new article in index -->
    <table class='table'>
        <!-- Start new link loop -->
        <{foreach item=article from=$article_list name=article}>
            <tr>
                <td class='top center'>
                    <{include file='db:wgarticle_article_list.tpl' article=$article}>
                </td>
            </tr>
        <{/foreach}>
        <!-- End new link loop -->
    </table>
    <{if $pagenav_art|default:''}>
        <div class="xo-pagenav floatright"><{$pagenav_art}></div>
        <div class="clear spacer"></div>
    <{/if}>
<{else}>
    <h2><{$smarty.const._MD_WGARTICLE_INDEX_THEREARE_NO_ARTICLES}></h2>
<{/if}>
<{include file='db:wgarticle_footer.tpl' }>
