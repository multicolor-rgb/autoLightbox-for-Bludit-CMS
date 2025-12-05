<?php
class autoLightbox extends Plugin
{
    public function siteHead()
    {

        global $SITEURL;
        echo '<link rel="stylesheet" href="' . DOMAIN_PLUGINS . 'autoLightbox/glightbox/glightbox.min.css">';

        global $page;


        $string = html_entity_decode($page->content());
        function wrap_images_in_link($matches)
        {
            $img_tag = $matches[0]; // Cały tag <img>
            // no replacement if css class "no-lightbox" is present
            if (preg_match('/class\s*=\s*["\'][^"\']*no-lightbox[^"\']*["\']/i', $img_tag)) {
                return $img_tag;
            }
            preg_match('/src="([^"]+)"/', $img_tag, $src_match); // Wyszukaj src
            $src_url = $src_match[1]; // Pobierz url z src
            return '<a href="' . $src_url . '" class="glightbox">' . $img_tag . '</a>'; // Zwróć nowy kod z <a> wokół <img>
        }

        $newcontent = preg_replace_callback('/<img[^>]*src="[^"]+"[^>]*>/', 'wrap_images_in_link', $string);



        $page->setField('content', $newcontent);
    }

    public function siteBodyEnd(){

        echo '<script src="' . DOMAIN_PLUGINS . 'autoLightbox/glightbox/glightbox.min.js"></script>';

        echo "
    <script type='text/javascript'>
    const lightbox = GLightbox({
        touchNavigation: true,
        loop: true,
        autoplayVideos: true
    });
    </script>
    ";
    

    }
}
?>
