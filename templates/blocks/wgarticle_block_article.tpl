<{assign var="style" value=$blockstyle|default:'table'}>

<{if $style == '1card'}>
    <{assign var="rowcols" value="row-cols-1"}>
<{elseif $style == '2cards'}>
    <{assign var="rowcols" value="row-cols-1 row-cols-md-2"}>
<{elseif $style == '3cards'}>
    <{assign var="rowcols" value="row-cols-1 row-cols-md-2 row-cols-lg-3"}>
<{elseif $style == '4cards'}>
    <{assign var="rowcols" value="row-cols-1 row-cols-sm-2 row-cols-lg-4"}>
<{elseif $style == '6cards'}>
    <{assign var="rowcols" value="row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-6"}>
<{else}>
    <{assign var="rowcols" value=""}>
<{/if}>

<{if $rowcols == ''}>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
            <tr class="head">
                <th class="center text-center"><{$smarty.const._MD_WGARTICLE_ARTICLE_TITLE}></th>
                <th class="center text-center"><{$smarty.const._MD_WGARTICLE_ARTICLE_BODY}></th>
                <th class="center text-center"><{$smarty.const._MD_WGARTICLE_ARTICLE_IMAGE}></th>
                <th>&nbsp;</th>
            </tr>
            </thead>
            <{if $block|default:[]|count > 0}>
            <tbody>
            <{foreach item=article from=$block}>
                <tr class="<{cycle values='odd, even'}>">
                    <td class="center text-center"><{$article.title|default:''|escape:'html'}></td>
                    <td class="center text-center"><{$article.body_short|default:''}></td>
                    <td class="center text-center">
                        <{if $article.image|default:'' != ''}>
                    <img class="img-fluid" style="max-width: 150px;" src="<{$wgarticle_upload_url|default:''|escape:'html'}>/images/article/<{$article.image|escape:'html'}>" alt="<{$article.title|default:''|escape:'html'}>">
                        <{/if}>
                    </td>
                    <td class="center text-center">
                        <a href="<{$wgarticle_url|default:''|escape:'html'}>/article.php?op=show&article=<{$article.slug|default:''|escape:'url'}>" title="<{$smarty.const._MB_WGARTICLE_ARTICLE_GOTO|escape:'html'}>"><{$smarty.const._MB_WGARTICLE_ARTICLE_GOTO|escape:'html'}></a>
                    </td>
                </tr>
                <{/foreach}>
            </tbody>
            <{/if}>
            <tfoot><tr><td colspan="4">&nbsp;</td></tr></tfoot>
        </table>
    </div>
<{else}>
    <div class="row <{$rowcols}> g-4">
        <{foreach item=article from=$block|default:[]}>
        <{assign var="pos" value=$article.image_pos|default:'top'}>
        <{assign var="img" value=$article.image|default:''}>
        <{assign var="side" value=false}>
        <{if ($pos == 'left' || $pos == 'right') && $img != '' && $img != 'blank.gif'}>
        <{assign var="side" value=true}>
        <{/if}>
        <{capture assign="src"}><{$wgarticle_upload_url|default:''|escape:'html'}>/images/article/<{$img|escape:'html'}><{/capture}>
        <div class="col">
            <div class="card h-100">
                <{if $pos == 'top' && $img != ''}>
            <img class="card-img-top" src="<{$src}>" alt="<{$article.title|default:''|escape:'html'}>">
                <{/if}>
                <div class="card-body">
                    <h5 class="card-title"><{$article.title|default:''|escape:'html'}></h5>
                    <{if $side}>
                    <div class="row g-2">
                        <div class="col-4<{if $pos == 'right'}> order-2<{/if}>">
                            <img class="img-fluid rounded" src="<{$src}>" alt="<{$article.title|default:''|escape:'html'}>">
                        </div>
                        <div class="col-8">
                            <div class="card-text"><{$article.body_short|default:''}></div>
                        </div>
                    </div>
                    <{else}>
                    <div class="card-text"><{$article.body_short|default:''}></div>
                    <{/if}>
                </div>
                <{if $pos == 'bottom' && $img != ''}>
            <img class="img-fluid" src="<{$src}>" alt="<{$article.title|default:''|escape:'html'}>">
                <{/if}>
                <div class="card-footer bg-transparent border-0 text-center">
                    <a class="btn btn-primary btn-sm" href="<{$wgarticle_url|default:''|escape:'html'}>/article.php?op=show&article=<{$article.slug|default:''|escape:'url'}>"><{$smarty.const._MB_WGARTICLE_ARTICLE_GOTO|escape:'html'}></a>
                </div>
            </div>
        </div>
        <{/foreach}>
    </div>
<{/if}>
