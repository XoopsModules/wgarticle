<ol class='breadcrumb'>
    <li class='breadcrumb-item'><a href='<{xoAppUrl 'index.php'}>' title='<{$smarty.const._MD_WGARTICLE_HOME}>'><i class="glyphicon glyphicon-home fa fa-home"></i></a></li>
    <{foreach item=itm from=$xoBreadcrumbs name=bcloop}>
    <li class='breadcrumb-item'>
        <{if $itm.link|default:''}>
            <a href='<{$itm.link|default:''|escape:'html'}>' title='<{$itm.title|default:''|escape:'html'}>'><{$itm.title|default:''|escape:'html'}></a>
        <{else}>
            <{$itm.title|default:''|escape:'html'}>
        <{/if}>
    </li>
    <{/foreach}>
</ol>
