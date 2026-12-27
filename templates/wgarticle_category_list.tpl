<i id='catId_<{$category.id|default:false}>'></i>
<div class="wga-category-body">
    <h2 class="wga-header"><{$category.name|default:''|escape:'html'}></h2>

    <{if $image_pos_top == $category.image_pos|default:0}>
        <!-- image position top -->
        <div class="row">
            <div class="col-xs-12 col-md-12">
                <img class="center img-fluid img-responsive wgarticle-category-img" src="<{$wgarticle_upload_url|default:''|escape:'html'}>/images/category/<{$category.image|default:false}>" alt="<{$category.name|default:false}>" >
            </div>
            <div class="col-xs-12 col-md-12">
                <{$category.descr_short|default:false}>
            </div>
        </div>
    <{/if}>

    <{if $image_pos_left == $category.image_pos|default:0}>
        <!-- image position left -->
        <div class="row">
            <div class="col-xs-12 col-md-4">
                <img class="center img-fluid img-responsive wgarticle-category-img" src="<{$wgarticle_upload_url|default:''|escape:'html'}>/images/category/<{$category.image|default:false}>" alt="<{$category.name|default:false}>" >
            </div>
            <div class="col-xs-12 col-md-8"><{$category.descr_short|default:false}></div>
        </div>
    <{/if}>

    <{if $image_pos_right == $category.image_pos|default:0}>
        <!-- image position right -->
        <div class="row">
            <div class="col-xs-12 col-md-8"><{$category.descr_short|default:false}></div>
            <div class="col-xs-12 col-md-4">
                <img class="center img-fluid img-responsive wgarticle-category-img" src="<{$wgarticle_upload_url|default:''|escape:'html'}>/images/category/<{$category.image|default:false}>" alt="<{$category.name|default:false}>" >
            </div>
        </div>
    <{/if}>

    <{if $image_pos_bottom == $category.image_pos|default:0}>
        <!-- image position bottom -->
        <div class="row">
            <div class="col-xs-12 col-md-12">
                <{$category.descr_short|default:false}>
            </div>
            <div class="col-xs-12 col-md-12">
                <img class="center img-fluid img-responsive wgarticle-category-img" src="<{$wgarticle_upload_url|default:''|escape:'html'}>/images/category/<{$category.image|default:false}>" alt="<{$category.name|default:false}>" >
            </div>
        </div>
    <{/if}>
</div>
<div class='col-sm-12 right'>
    <a class='btn btn-success right' href='category.php?op=show&amp;category=<{$category.slug|default:false}>&amp;start=<{$start|default:0}>&amp;limit=<{$limit|default:0}>' title='<{$smarty.const._MD_WGARTICLE_DETAILS}>'><{$smarty.const._MD_WGARTICLE_DETAILS}></a>
</div>
