<?php
include_once 'api/assets/libs/class.database.php';
global $database;

$eventId = intval($_GET['eventid'] ?? 0);
$uploadType = $_GET['type'] ?? '';

$galleryQuery = "SELECT id, title  FROM tbl_gallery WHERE eventid = $eventId AND status='Active'";
$galleryRes = $database->query($galleryQuery);

if ($galleryRes && $database->num_rows($galleryRes) > 0) {
    while ($g = $database->fetch_array($galleryRes)) {
        if ($uploadType === 'Images') {
            $imgRes = $database->query("SELECT imageName FROM tbl_gallery_attachement WHERE galleryIdfk = {$g['id']}");
            while ($img = $database->fetch_array($imgRes)) {
                echo '<div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="100ms" data-category="nature">
                        <div class="gallery-page__single">
                            <div class="gallery-page__img">
                                <img src="' . IMAGE_BASE_PATH . $img['imageName'] . '" alt="' . $img['imageName'] . '" style="min-width:100%;">
                                 <div class="classabsolute">
                                     <h4 class="text-center text-lg font-semibold tracking-wide" style="color:black;">'
                    . htmlspecialchars($g['title']) .
                    '</h4>
                                 </div>
                                
                            </div>
                        </div>
                      </div>';
            }
        } elseif ($uploadType === 'Youtube Video Link') {
            $linkRes = $database->query("SELECT link FROM tbl_gallery_link WHERE galleryId = {$g['id']}");
            while ($lnk = $database->fetch_array($linkRes)) {
                parse_str(parse_url($lnk['link'], PHP_URL_QUERY), $ytParams);
                $ytId = $ytParams['v'] ?? '';
                echo '<div class="col-xl-4 col-lg-6 col-md-6">
                        <div class="gallery-page__single">
                            <iframe width="100%" height="250" src="https://www.youtube.com/embed/' . $ytId . '" frameborder="0" allowfullscreen></iframe>
                        </div>
                      </div>';
            }
        }
    }
}
