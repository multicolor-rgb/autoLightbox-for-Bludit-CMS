<?php

class autoLightbox extends Plugin
{
    public function siteHead()
    {
        echo '<link rel="stylesheet" href="' .
            DOMAIN_PLUGINS .
            'autoLightbox/glightbox/glightbox.min.css">';
    }

    public function siteBodyEnd()
    {
        global $WHERE_AM_I;

        echo '<script src="' .
            DOMAIN_PLUGINS .
            'autoLightbox/glightbox/glightbox.min.js"></script>';

        echo '<script>window.autoLightboxWhereAmI=' .
            json_encode($WHERE_AM_I) .
            ';</script>';

        echo <<<'HTML'
<script>
document.addEventListener('DOMContentLoaded',function(){

if(typeof GLightbox==='undefined'||window.autoLightboxWhereAmI==='search')return;

function url(img){
    for(var a of ['data-lazyloading','data-src','data-original','src']){
        var v=img.getAttribute(a);
        if(v&&v.indexOf('data:')!==0&&v.indexOf('javascript:')!==0)return v.trim();
    }
    return null;
}

function path(u){
    try{
        var p=new URL(u,location.origin).pathname;
        return p.length>1?p.replace(/\/+$/,''):p;
    }catch(e){return '';}
}

var current=path(location.href);

function excluded(img){
    if(!img)return true;

    var containers=[
        'header','footer','aside','nav',
        '.header','.site-header','.main-header', '.card-img-top',
        '.footer','.site-footer','.main-footer',
        '.sidebar','.side-bar','.left-sidebar','.right-sidebar',
        '.widget','.widgets',
        '.navigation','.navbar','.menu','.site-menu','.main-menu',
        '.logo','.site-logo','.branding',
        '.social-icons','.social-links','.share-buttons',
        '.breadcrumb','.breadcrumbs','.pagination',
        '.search','.search-results',
        '.related-posts','.related','.comments','.comment',
        '.author-box','.author-info'
    ];

    for(var c of containers)
        if(img.closest(c))return true;

    var s=(
        img.getAttribute('src')||
        img.getAttribute('data-src')||
        img.getAttribute('data-lazyloading')||
        ''
    ).toLowerCase();

    if(/favicon|icon|logo|avatar|\.svg/.test(s))return true;

    var cl=(img.className||'').toString().toLowerCase();
    if(/icon|favicon|logo|avatar|thumbnail/.test(cl))return true;

    if(
        img.hasAttribute('data-icon')||
        img.hasAttribute('data-logo')||
        img.hasAttribute('data-avatar')||
        img.hasAttribute('aria-hidden')
    )return true;

    var w=parseInt(img.getAttribute('width'),10);
    var h=parseInt(img.getAttribute('height'),10);

    return !isNaN(w)&&!isNaN(h)&&w>0&&h>0&&w<=64&&h<=64;
}

function postUrl(img){
    var n=img;

    for(var x=0;x<8&&n;x++){

        var links=n.querySelectorAll?
            n.querySelectorAll('a[href]'):[];

        for(var l of links){
            try{
                if(new URL(l.href).origin!==location.origin)continue;
            }catch(e){continue;}

            var p=path(l.href);
            if(p===current)return p;
        }

        if(n.parentElement){
            var pl=n.parentElement.querySelectorAll('a[href]');

            for(var l of pl){
                try{
                    if(new URL(l.href).origin!==location.origin)continue;
                }catch(e){continue;}

                var p=path(l.href);
                if(p)return p;
            }
        }

        n=n.parentElement;
    }

    return '';
}

var galleries={};

function add(img,id){

    if(
        !img||
        img.dataset.autoLightboxProcessed==='1'||
        excluded(img)
    )return;

    var src=url(img);
    if(!src)return;

    var link=img.closest('a');

    if(!link){
        link=document.createElement('a');
        link.href=src;
        img.parentNode.insertBefore(link,img);
        link.appendChild(img);
    }else if(!link.getAttribute('href')){
        link.href=src;
    }

    link.classList.add('glightbox','auto-lightbox-link');

    if(!galleries[id])galleries[id]=[];

    galleries[id].push({
        href:src,
        type:'image',
        title:img.alt||''
    });

    link.dataset.autoLightboxGallery=id;
    link.dataset.autoLightboxIndex=galleries[id].length-1;
    img.dataset.autoLightboxProcessed='1';
}

var images=document.querySelectorAll('img');

if(window.autoLightboxWhereAmI==='page'){

    for(var img of images)
        add(img,'current-page');

}else{

    for(var img of images){

        if(excluded(img))continue;

        var p=postUrl(img);

        if(p)add(img,'post-'+p);
    }
}

Object.keys(galleries).forEach(function(id){

    var items=galleries[id];
    if(!items.length)return;

    var box=GLightbox({
        elements:items,
        touchNavigation:true,
        loop:true,
        autoplayVideos:true
    });

    document.querySelectorAll(
        'a.auto-lightbox-link'
    ).forEach(function(link){

        if(link.dataset.autoLightboxGallery!==id)return;

        link.addEventListener('click',function(e){

            e.preventDefault();

            box.openAt(
                parseInt(
                    link.dataset.autoLightboxIndex,
                    10
                )||0
            );
        });
    });
});

});
</script>
HTML;
    }
}
?>
