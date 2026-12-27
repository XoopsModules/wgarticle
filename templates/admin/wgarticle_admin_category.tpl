<!-- Header -->
<{include file='db:wgarticle_admin_header.tpl' }>

<{if $category_list|default:''}>
    <table class='outer'>
        <thead>
            <tr class='head'>
                <th class="center"><{$smarty.const._MD_WGARTICLE_CATEGORY_ID}></th>
                <th class="center"><{$smarty.const._MD_WGARTICLE_CATEGORY_NAME}></th>
                <th class="center"><{$smarty.const._MD_WGARTICLE_CATEGORY_SLUG}></th>
                <th class="center"><{$smarty.const._MD_WGARTICLE_CATEGORY_DESCR}></th>
                <th class="center"><{$smarty.const._MD_WGARTICLE_CATEGORY_IMAGE}></th>
                <th class="center"><{$smarty.const._MD_WGARTICLE_IMAGEPOS}></th>
                <th class="center"><{$smarty.const._AM_WGARTICLE_CATEGORY_SORT_TEXT}></th>
                <th class="center"><{$smarty.const._MD_WGARTICLE_CATEGORY_WEIGHT}></th>
                <th class="center"><{$smarty.const._MD_WGARTICLE_CATEGORY_DATE_MODIFIED}></th>
                <th class="center"><{$smarty.const._MD_WGARTICLE_CATEGORY_SUBMITTER}></th>
                <th class="center width5"><{$smarty.const._MD_WGARTICLE_FORM_ACTION}></th>
            </tr>
        </thead>
        <{if $category_count|default:''}>
        <tbody>
            <{foreach item=category from=$category_list}>
            <tr class='<{cycle values='odd, even'}>'>
                <td class='center'><{$category.id|default:false}></td>
                <td class='center'><{$category.name|default:''|escape:'html'}></td>
                <td class='center'><{$category.slug|default:''|escape:'html'}></td>
                <td class='center'><{$category.descr_short|default:''|escape:'html'}></td>
                <td class='center'>
                    <{if $category.image|default:''}>
                        <img src="<{$wgarticle_upload_url|default:''|escape:'html'}>/images/category/<{$category.image|default:''|escape:'html'}>" alt="category" style="max-width:100px" >
                    <{/if}>
                </td>
                <td class='center'>
                    <{if $category.image|default:''}>
                        <{$category.image_pos_text|default:''|escape:'html'}>
                    <{/if}>
                </td>
                <td class='center'><{$category.sort_text|default:''|escape:'html'}></td>
                <td class='center'><{$category.weight|default:''|escape:'html'}></td>
                <td class='center'><{$category.date_modified_text|default:''|escape:'html'}></td>
                <td class='center'><{$category.submitter_text|default:''|escape:'html'}></td>
                <td class="center width5 xo-buttons">
                    <a href="category.php?op=edit&amp;category=<{$category.slug|default:false}>&amp;start=<{$start|default:0}>&amp;limit=<{$limit|default:0}>" title="<{$smarty.const._EDIT}>"><i class='fa fa-edit'></i></a>
                    <a href="category.php?op=clone&amp;id_source=<{$category.id|default:false}>" title="<{$smarty.const._CLONE}>"><i class='fa fa-copy'></i></a>
                    <a href="category.php?op=delete&amp;category=<{$category.slug|default:false}>" title="<{$smarty.const._DELETE}>"><i class='fa fa-trash'></i></a>
                </td>
            </tr>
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
