<style>
    .wga-article-img img {
        max-width:200px;
    }
</style>

<i id='artId_<{$article.id|default:false}>'></i>
<div class="wga-article-body">
    <h2 class="wga-header"><{$article.title|default:''|escape:'html'}></h2>

    <{if $image_pos_top == $article.image_pos|default:0}>
        <!-- image position top -->
        <div class="row">
            <div class="col-xs-12 col-md-12 wga-article-img">
                <img class="center img-fluid img-responsive" src="<{$wgarticle_upload_url|default:''|escape:'html'}>/images/article/<{$article.image|default:false}>" alt="<{$article.title|default:false}>" >
            </div>
            <div class="col-xs-12 col-md-12">
                <{$article.body_text|default:false}>
            </div>
        </div>
    <{/if}>

    <{if $image_pos_left == $article.image_pos|default:0}>
        <!-- image position left -->
        <div class="row">
            <div class="col-xs-12 col-md-4 wga-article-img">
                <img class="center img-fluid img-responsive" src="<{$wgarticle_upload_url|default:''|escape:'html'}>/images/article/<{$article.image|default:false}>" alt="<{$article.title|default:false}>" >
            </div>
            <div class="col-xs-12 col-md-8"><{$article.body_text|default:false}></div>
        </div>
    <{/if}>

    <{if $image_pos_right == $article.image_pos|default:0}>
        <!-- image position right -->
        <div class="row">
            <div class="col-xs-12 col-md-8"><{$article.body_text|default:false}></div>
            <div class="col-xs-12 col-md-4 wga-article-img">
                <img class="center img-fluid img-responsive" src="<{$wgarticle_upload_url|default:''|escape:'html'}>/images/article/<{$article.image|default:false}>" alt="<{$article.title|default:false}>" >
            </div>
        </div>
    <{/if}>

    <{if $image_pos_bottom == $article.image_pos|default:0}>
        <!-- image position bottom -->
        <div class="row">
            <div class="col-xs-12 col-md-12">
                <{$article.body_text|default:false}>
            </div>
            <div class="col-xs-12 col-md-12 wga-article-img">
                <img class="center img-fluid img-responsive" src="<{$wgarticle_upload_url|default:''|escape:'html'}>/images/article/<{$article.image|default:false}>" alt="<{$article.title|default:false}>" >
            </div>
        </div>
    <{/if}>
</div>
<div class='col-sm-12 right'>
    <{if $show_item|default:false}>
        <a class='btn btn-success right' href='article.php?op=list&amp;start=<{$start|default:0}>&amp;limit=<{$limit|default:0}>' title='<{$smarty.const._MD_WGARTICLE_ARTICLE_LIST}>'><{$smarty.const._MD_WGARTICLE_ARTICLE_LIST}></a>
    <{/if}>
    <{if $article.perm_submit|default:false}>
        <a class='btn btn-primary right' href='<{$wgarticle_url|default:''|escape:'html'}>/admin/article.php?op=edit&amp;article=<{$article.slug|default:false}>&amp;start=<{$start|default:0}>&amp;limit=<{$limit|default:0}>' title='<{$smarty.const._EDIT}>'><{$smarty.const._EDIT}></a>
        <a class='btn btn-primary right' href='<{$wgarticle_url|default:''|escape:'html'}>/admin/article.php?op=clone&amp;id_source=<{$article.id|default:false}>' title='<{$smarty.const._CLONE}>'><{$smarty.const._CLONE}></a>
        <a class='btn btn-danger right' href='<{$wgarticle_url|default:''|escape:'html'}>/admin/article.php?op=delete&amp;article=<{$article.slug|default:false}>' title='<{$smarty.const._DELETE}>'><{$smarty.const._DELETE}></a>
    <{/if}>
</div>
