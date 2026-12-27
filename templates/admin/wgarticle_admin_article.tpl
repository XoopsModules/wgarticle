<!-- Header -->
<{include file='db:wgarticle_admin_header.tpl' }>


<{if $form_select|default:''}>
    <div class="wgarticle-art-select-cat">
        <{$form_select|default:false}>
    </div>
<{/if}>


<{if $article_list|default:''}>
    <table class='outer' id="sortable">
        <thead>
            <tr class='head'>
                <th class="center">&nbsp;</th>
                <th class="center"><{$smarty.const._MD_WGARTICLE_ARTICLE_ID}></th>
                <{if $use_categories|default:false}>
                    <th class="center"><{$smarty.const._MD_WGARTICLE_ARTICLE_CATID}></th>
                <{/if}>
                <th class="center"><{$smarty.const._MD_WGARTICLE_ARTICLE_TITLE}></th>
                <th class="center"><{$smarty.const._MD_WGARTICLE_ARTICLE_SLUG}></th>
                <th class="center"><{$smarty.const._MD_WGARTICLE_ARTICLE_BODY}></th>
                <th class="center"><{$smarty.const._MD_WGARTICLE_ARTICLE_IMAGE}></th>
                <th class="center"><{$smarty.const._MD_WGARTICLE_IMAGEPOS}></th>
                <th class="center"><{$smarty.const._MD_WGARTICLE_ARTICLE_STATUS}></th>
                <{if $use_publish|default:false}>
                    <th class="center"><{$smarty.const._MD_WGARTICLE_ARTICLE_DATE_PUBLISH_FROM}></th>
                    <th class="center"><{$smarty.const._MD_WGARTICLE_ARTICLE_DATE_PUBLISH_TO}></th>
                <{/if}>
                <{if $use_weight|default:false}>
                    <th class="center"><{$smarty.const._MD_WGARTICLE_ARTICLE_WEIGHT}></th>
                <{/if}>
                <th class="center"><{$smarty.const._MD_WGARTICLE_ARTICLE_DATE_CREATED}></th>
                <th class="center"><{$smarty.const._MD_WGARTICLE_ARTICLE_DATE_MODIFIED}></th>
                <th class="center"><{$smarty.const._MD_WGARTICLE_ARTICLE_SUBMITTER}></th>
                <th class="center width5"><{$smarty.const._MD_WGARTICLE_FORM_ACTION}></th>
            </tr>
        </thead>
        <{if $article_count|default:''}>
        <tbody>
            <{foreach item=article from=$article_list}>
                <{if $article.perm_artview|default:false}>
                    <tr class='<{cycle values='odd, even'}>' id="order_<{$article.id}>">
                        <td class="center">
                            <{if $article_count|default:0 > 1}>
                                <i class="icon-sortable fa-solid fa-up-down-left-right"></i>
                            <{/if}>
                        </td>
                        <td class='center'><{$article.id|default:false}></td>
                        <{if $use_categories|default:false}>
                            <td class='center'>
                                <{if $article.invalidcat|default:false}>
                                    <i class="fa-solid fa-triangle-exclamation wgarticle-i-warning"></i>
                                <{/if}>
                                <{$article.catname|default:''|escape:'html'}>
                            </td>
                        <{/if}>
                        <td class='center'><{$article.title|default:''|escape:'html'}></td>
                        <td class='center'><{$article.slug|default:''|escape:'html'}></td>
                        <td class='center'><{$article.body_short|default:''}></td>
                        <td class='center'><img src="<{$wgarticle_upload_url|default:''|escape:'html'}>/images/article/<{$article.image|default:''|escape:'html'}>" alt="article" style="max-width:100px" ></td>
                        <td class='center'><{$article.image_pos_text|default:''|escape:'html'}></td>
                        <td class='center'>
                            <{if $article.status|default:0 == 1}>
                                <i class="fa-solid fa-eye-slash wgarticle-i-default" title="<{$article.status_text|default:''|escape:'html'}>"></i>
                            <{elseif $article.status|default:0 == 2}>
                                <i class="fa-solid fa-arrow-right-to-bracket wgarticle-i-default" title="<{$article.status_text|default:''|escape:'html'}>"></i>
                            <{elseif $article.status|default:0 == 3}>
                                <i class="fa-solid fa-check-double wgarticle-i-default" title="<{$article.status_text|default:''|escape:'html'}>"></i>
                            <{elseif $article.status|default:0 == 4}>
                                <i class="fa-solid fa-eye wgarticle-i-success" title="<{$article.status_text|default:''|escape:'html'}>"></i>
                            <{else}>
                                <i class="fa-regular fa-rectangle-xmark wgarticle-i-warning" title="<{$article.status_text|default:''|escape:'html'}>"></i>
                            <{/if}>
                        <{if $use_publish|default:false}>
                            <td class='center'><{$article.date_publish_from_text|default:''|escape:'html'}></td>
                            <td class='center'><{$article.date_publish_to_text|default:''|escape:'html'}></td>
                        <{/if}>
                        <{if $use_weight|default:false}>
                            <td class='center'><{$article.weight|default:''|escape:'html'}></td>
                        <{/if}>
                        <td class='center'><{$article.date_created_text|default:''|escape:'html'}></td>
                        <td class='center'><{$article.date_modified_text|default:''|escape:'html'}></td>
                        <td class='center'><{$article.submitter_text|default:''|escape:'html'}></td>
                        <td class="center width5 xo-buttons">
                            <{if $article.perm_artsubmit|default:false}>
                                <a href="article.php?op=edit&amp;article=<{$article.slug|default:false}>&amp;start=<{$start|default:0}>&amp;limit=<{$limit|default:0}>" title="<{$smarty.const._EDIT}>"><i class='fa fa-edit'></i></a>
                                <a href="article.php?op=clone&amp;id_source=<{$article.id|default:false}>" title="<{$smarty.const._CLONE}>"><i class='fa fa-copy'></i></a>
                                <a href="article.php?op=delete&amp;article=<{$article.slug|default:false}>" title="<{$smarty.const._DELETE}>"><i class='fa fa-trash'></i></a>
                            <{/if}>
                        </td>
                    </tr>
                <{/if}>
            <{/foreach}>
        </tbody>
        <{/if}>
    </table>
    <div class="clear">&nbsp;</div>
    <{if $pagenav|default:''}>
        <div class="xo-pagenav floatright"><{$pagenav|default:false}></div>
        <div class="clear spacer"></div>
    <{/if}>
<{/if}>
<{if $form|default:''}>
    <{$form|default:false}>
<{/if}>
<{if $error|default:''}>
    <div class="errorMsg"><strong><{$error|default:false}></strong></div>
<{/if}>

<!-- Footer -->
<{include file='db:wgarticle_admin_footer.tpl' }>


<script>
    $(document).ready(function () {

        function saveItemOrder(element) {
            var list = element.sortable("serialize");
            var token = $("#xoopsSortToken").val();

            $.post("article.php?op=order&start=<{$start}>", list + "&XOOPS_TOKEN_REQUEST=<{$wgarticle_btn_token|default:''|escape}>")
                .fail(function (xhr) {
                    console.error("Error when sorting:", xhr.responseText);
                });
        }

        $("#sortable > tbody").sortable({
            items: "tr:has(td)",
            opacity: 0.6,
            cursor: "move",

            update: function (event, ui) {
                saveItemOrder($(this));
            },

            receive: function (event, ui) {
                saveItemOrder($(this));
            }

        }).disableSelection();

    });
</script>

