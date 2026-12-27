<style>
    .wga-category-img img {
        max-width:200px;
    }
</style>

<i id='catId_<{$category.id|default:false}>'></i>
<div class="wga-category-body">
    <h2 class="wga-header"><{$category.name|default:''|escape:'html'}></h2>

    <{if $image_pos_top == $category.image_pos|default:0}>
        <!-- image position top -->
        <div class="row">
            <div class="col-xs-12 col-md-12 wga-category-img">
                <img class="center img-fluid img-responsive" src="<{$wgarticle_upload_url|default:''|escape:'html'}>/images/category/<{$category.image|default:false}>" alt="<{$category.name|default:false}>" >
            </div>
            <div class="col-xs-12 col-md-12">
                <{$category.descr_text|default:false}>
            </div>
        </div>
    <{/if}>

    <{if $image_pos_left == $category.image_pos|default:0}>
        <!-- image position left -->
        <div class="row">
            <div class="col-xs-12 col-md-4 wga-category-img">
                <img class="center img-fluid img-responsive" src="<{$wgarticle_upload_url|default:''|escape:'html'}>/images/category/<{$category.image|default:false}>" alt="<{$category.name|default:false}>" >
            </div>
            <div class="col-xs-12 col-md-8"><{$category.descr_text|default:false}></div>
        </div>
    <{/if}>

    <{if $image_pos_right == $category.image_pos|default:0}>
        <!-- image position right -->
        <div class="row">
            <div class="col-xs-12 col-md-8"><{$category.descr_text|default:false}></div>
            <div class="col-xs-12 col-md-4 wga-category-img">
                <img class="center img-fluid img-responsive" src="<{$wgarticle_upload_url|default:''|escape:'html'}>/images/category/<{$category.image|default:false}>" alt="<{$category.name|default:false}>" >
            </div>
        </div>
    <{/if}>

    <{if $image_pos_bottom == $category.image_pos|default:0}>
        <!-- image position bottom -->
        <div class="row">
            <div class="col-xs-12 col-md-12">
                <{$category.descr_text|default:false}>
            </div>
            <div class="col-xs-12 col-md-12 wga-category-img">
                <img class="center img-fluid img-responsive" src="<{$wgarticle_upload_url|default:''|escape:'html'}>/images/category/<{$category.image|default:false}>" alt="<{$category.name|default:false}>" >
            </div>
        </div>
    <{/if}>
</div>
<div class='col-sm-12 right'>
    <{if $show_item|default:false}>
        <a class='btn btn-success right' href='category.php?op=list&amp;start=<{$start|default:0}>&amp;limit=<{$limit|default:0}>' title='<{$smarty.const._MD_WGARTICLE_CATEGORY_LIST}>'><{$smarty.const._MD_WGARTICLE_CATEGORY_LIST}></a>
    <{/if}>
    <a class='btn btn-success right' href='article.php?op=list&amp;category=<{$category.slug|default:false}>' title='<{$smarty.const._MD_WGARTICLE_ARTICLE_LIST}>'><{$smarty.const._MD_WGARTICLE_ARTICLE_LIST}></a>
    <{if $perm_submit|default:false}>
        <a class='btn btn-primary right' href='category.php?op=edit&amp;category=<{$category.slug|default:false}>&amp;start=<{$start|default:0}>&amp;limit=<{$limit|default:0}>' title='<{$smarty.const._EDIT}>'><{$smarty.const._EDIT}></a>
        <a class='btn btn-primary right' href='category.php?op=clone&amp;id_source=<{$category.id|default:false}>' title='<{$smarty.const._CLONE}>'><{$smarty.const._CLONE}></a>
        <a class='btn btn-danger right' href='category.php?op=delete&amp;category=<{$category.slug|default:false}>' title='<{$smarty.const._DELETE}>'><{$smarty.const._DELETE}></a>
    <{/if}>
</div>
