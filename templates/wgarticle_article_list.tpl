<i id='artId_<{$article.id|default:false}>'></i>
<div class="wga-article-body">
    <h2 class="wga-header"><{$article.title|default:''|escape:'html'}></h2>

    <{if $image_pos_top == $article.image_pos|default:0}>
        <!-- image position top -->
        <div class="row">
            <div class="col-xs-12 col-md-12">
                <img class="center img-fluid img-responsive wgarticle-article-img" src="<{$wgarticle_upload_url|default:''|escape:'html'}>/images/article/<{$article.image|default:false}>" alt="<{$article.title|default:false}>" >
            </div>
            <div class="col-xs-12 col-md-12">
                <{$article.body_short|default:false}>
            </div>
        </div>
    <{/if}>

    <{if $image_pos_left == $article.image_pos|default:0}>
        <!-- image position left -->
        <div class="row">
            <div class="col-xs-12 col-md-4">
                <img class="center img-fluid img-responsive wgarticle-article-img" src="<{$wgarticle_upload_url|default:''|escape:'html'}>/images/article/<{$article.image|default:false}>" alt="<{$article.title|default:false}>" >
            </div>
            <div class="col-xs-12 col-md-8"><{$article.body_short|default:false}></div>
        </div>
    <{/if}>

    <{if $image_pos_right == $article.image_pos|default:0}>
        <!-- image position right -->
        <div class="row">
            <div class="col-xs-12 col-md-8"><{$article.body_short|default:false}></div>
            <div class="col-xs-12 col-md-4">
                <img class="center img-fluid img-responsive wgarticle-article-img" src="<{$wgarticle_upload_url|default:''|escape:'html'}>/images/article/<{$article.image|default:false}>" alt="<{$article.title|default:false}>" >
            </div>
        </div>
    <{/if}>

    <{if $image_pos_bottom == $article.image_pos|default:0}>
        <!-- image position bottom -->
        <div class="row">
            <div class="col-xs-12 col-md-12">
                <{$article.body_short|default:false}>
            </div>
            <div class="col-xs-12 col-md-12">
                <img class="center img-fluid img-responsive wgarticle-article-img" src="<{$wgarticle_upload_url|default:''|escape:'html'}>/images/article/<{$article.image|default:false}>" alt="<{$article.title|default:false}>" >
            </div>
        </div>
    <{/if}>
</div>
<div class='col-sm-12 right'>
    <a class='btn btn-success right' href='article.php?op=show&amp;article=<{$article.slug|default:false}>&amp;start=<{$start|default:0}>&amp;limit=<{$limit|default:0}>' title='<{$smarty.const._MD_WGARTICLE_DETAILS}>'><{$smarty.const._MD_WGARTICLE_DETAILS}></a>
</div>