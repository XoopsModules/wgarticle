<div class='panel-heading'><{$content_header|default:false}></div>
<div class='panel-body'>
    <div class='col-sm-3'><{$smarty.const._MD_WGARTICLE_ARTICLE_TITLE}>: </div>
    <div class='col-sm-8'><{$article.title|default:false}></div>
    <div class='col-sm-3'><{$smarty.const._MD_WGARTICLE_ARTICLE_BODY}>: </div>
    <div class='col-sm-8'><{$article.body_short|default:false}></div>
    <div class='col-sm-3'><{$smarty.const._MD_WGARTICLE_ARTICLE_IMAGE}>: </div>
    <div class='col-sm-9'><img src='<{$wgarticle_upload_url|default:false}>/images/article/<{$article.image|default:false}>' alt='article' ></div>
</div>
