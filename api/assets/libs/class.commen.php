<?php
// include 'mail_function.php';
class pers
{
    public static function executeQuery($sql, $params, $types)
    {
        global $database;

        $stmt = $database->safePrepare($sql);

        if ($stmt) {
            // Prepare the bind parameters array
            $bindParams = [$types];
            foreach ($params as $key => $value) {
                // $bindParams[] = &$params[$key];
                if (is_null($value)) {
                    $bindParams[] = null;
                } else {
                    $bindParams[] = &$params[$key];
                }
            }

            // Bind parameters
            call_user_func_array([$stmt, 'bind_param'], $bindParams);

            // Execute the statement
            $result = $stmt->execute();

            // Close the statement
            $stmt->close();

            return $result;
        }

        return false;
    }

    // The modified executeQuery function (assuming it is the same as in the previous response)
    public static function executeQueryLoop($sql, $params, $types)
    {
        global $database;

        $stmt = $database->safePrepare($sql);

        if ($stmt) {
            // Prepare the bind parameters array
            $bindParams = array($types);
            foreach ($params as $key => $value) {
                // $bindParams[] = &$params[$key];
                if (is_null($value)) {
                    $bindParams[] = null;
                } else {
                    $bindParams[] = &$params[$key];
                }
            }

            // Bind parameters
            call_user_func_array(array($stmt, 'bind_param'), $bindParams);

            // Execute the statement
            $result = $stmt->execute();

            // Close the statement
            $stmt->close();

            return $result;
        }

        return false;
    }

    // Add a new function to execute query and fetch results
    public static function executeQueryWithFetch($sql, $params, $types)
    {
        global $database;

        $stmt = $database->safePrepare($sql);

        if ($stmt) {
            // Prepare the bind parameters array
            $bindParams = [$types];
            foreach ($params as $key => $value) {
                // $bindParams[] = &$params[$key];
                if (is_null($value)) {
                    $bindParams[] = null;
                } else {
                    $bindParams[] = &$params[$key];
                }
            }

            // Bind parameters
            call_user_func_array([$stmt, 'bind_param'], $bindParams);

            // Execute the statement
            $result = $stmt->execute();

            if ($result) {
                // Get the result
                $result = $stmt->get_result();

                // Fetch the row
                $row = $result->fetch_assoc();

                // Close the statement
                $stmt->close();

                return $row;
            }

            // Close the statement in case of an error
            $stmt->close();
        }

        return false;
    }
   

public static function attachmentDetails($image, $imageformat)
{
    global $database, $db;

    date_default_timezone_set('Asia/Kolkata');
    $date = date('d-m-Y');
    $uploadpath = './uploads';

    // Ensure upload directory exists and is writable
    if ( !is_writable($uploadpath)) {
        throw new Exception('Upload directory does not exist or is not writable');
    }

    // Generate unique file name with appropriate extension
    $ext = strtolower($imageformat) === 'pdf' ? '.pdf' : (strtolower($imageformat) === 'webp' ? '.webp' : '.webp');
    $verifyFileName = $date . '-' . uniqid() . $ext;
    $file = $uploadpath . '/' . $verifyFileName;

    // Handle PDF uploads
    if (strtolower($imageformat) === 'pdf') {
        $pdfData = base64_decode($image, true);
        if ($pdfData === false) {
            throw new Exception('Invalid base64 PDF data');
        }
        if (!file_put_contents($file, $pdfData)) {
            throw new Exception('Failed to save PDF file');
        }
        return $verifyFileName;
    }

    // Supported image formats
    $supportedFormats = ['jpeg', 'jpg', 'png', 'webp'];
    $imageformat = strtolower($imageformat);
    if (!in_array($imageformat, $supportedFormats)) {
        throw new Exception('Unsupported image format: ' . $imageformat);
    }

    // If input is not in full data URI format, add it
    if (strpos($image, 'data:image') === false) {
        $image = 'data:image/' . $imageformat . ';base64,' . $image;
    }

    if (!preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,/', $image, $matches)) {
        throw new Exception('Invalid image data URI');
    }

    $imagebase64 = substr($image, strlen($matches[0]));
    $imageData = base64_decode($imagebase64, true);
    if ($imageData === false) {
        throw new Exception('Invalid base64 image data');
    }

    // If it's already webp, no need to convert, just save
    if ($imageformat === 'webp') {
        if (!file_put_contents($file, $imageData)) {
            throw new Exception('Failed to save WebP image file');
        }
        return $verifyFileName;
    }

    // Convert to WebP
    ini_set('memory_limit', '256M');
    $tempFile = tempnam(sys_get_temp_dir(), 'img_') . '.' . $imageformat;
    file_put_contents($tempFile, $imageData);

    $sourceImage = imagecreatefromstring($imageData);
    if ($sourceImage === false) {
        unlink($tempFile);
        throw new Exception('Failed to create image from base64 string');
    }

    // Check if the image is palette-based and convert to truecolor if necessary
    if (imageistruecolor($sourceImage) === false) {
        $width = imagesx($sourceImage);
        $height = imagesy($sourceImage);
        $trueColorImage = imagecreatetruecolor($width, $height);
        if ($trueColorImage === false) {
            imagedestroy($sourceImage);
            unlink($tempFile);
            throw new Exception('Failed to create truecolor image');
        }
        // Copy the palette image to the truecolor image
        imagecopy($trueColorImage, $sourceImage, 0, 0, 0, 0, $width, $height);
        imagedestroy($sourceImage);
        $sourceImage = $trueColorImage;
    }

    // Read EXIF and adjust orientation if needed
    $exif = @exif_read_data($tempFile);
    $orientation = isset($exif['Orientation']) ? $exif['Orientation'] : 1;
    switch ($orientation) {
        case 3: $sourceImage = imagerotate($sourceImage, 180, 0); break;
        case 6: $sourceImage = imagerotate($sourceImage, -90, 0); break;
        case 8: $sourceImage = imagerotate($sourceImage, 90, 0); break;
    }

    // Save as WebP
    if (!imagewebp($sourceImage, $file, 80)) {
        imagedestroy($sourceImage);
        unlink($tempFile);
        throw new Exception('Failed to convert image to WebP');
    }

    imagedestroy($sourceImage);
    unlink($tempFile);

    return $verifyFileName;
}
public static function attachmentDetailsorg($image, $imageformat)
{
    global $database, $db;

    date_default_timezone_set('Asia/Kolkata');
    $date = date('d-m-Y');
    $uploadpath = './uploads';

    // Ensure upload directory exists and is writable
    if (!is_dir($uploadpath) || !is_writable($uploadpath)) {
        throw new Exception('Upload directory does not exist or is not writable');
    }

    // Generate unique file name
    $verifyFileName = $date . '-' . uniqid() . ($imageformat === 'pdf' ? '.pdf' : '.webp');
    $file = $uploadpath . '/' . $verifyFileName;

    // Handle PDF uploads
    if ($imageformat === 'pdf') {
        // Decode base64 PDF data
        $pdfData = base64_decode($image, true);
        if ($pdfData === false) {
            throw new Exception('Invalid base64 PDF data');
        }

        // Save PDF to the file system
        if (!file_put_contents($file, $pdfData)) {
            throw new Exception('Failed to save PDF file');
        }
    } else {
        // Handle image uploads
        // Validate image format
        $supportedFormats = ['jpeg', 'jpg', 'png'];
        if (!in_array(strtolower($imageformat), $supportedFormats)) {
            throw new Exception('Unsupported image format: ' . $imageformat);
        }

        // Check if GD supports WebP
        if (!function_exists('imagewebp')) {
            throw new Exception('WebP support is not enabled in GD library');
        }

        // Add data URI prefix if missing
        if (strpos($image, 'data:image') === false) {
            $image = 'data:image/' . $imageformat . ';base64,' . $image;
        }

        // Extract base64 data
        if (!preg_match('/^data:image\/(jpeg|jpg|png);base64,/', $image, $matches)) {
            throw new Exception('Invalid image data URI');
        }

        $imagebase64 = substr($image, strlen($matches[0]));
        $imageData = base64_decode($imagebase64, true);
        if ($imageData === false) {
            throw new Exception('Invalid base64 image data');
        }

        // Increase memory limit for large images
        ini_set('memory_limit', '256M');

        // Create image from base64 string
        $sourceImage = imagecreatefromstring($imageData);
        if ($sourceImage === false) {
            throw new Exception('Failed to create image from base64 string');
        }

        // Convert to WebP with quality 80 (adjustable)
        if (!imagewebp($sourceImage, $file, 80)) {
            imagedestroy($sourceImage);
            throw new Exception('Failed to convert image to WebP');
        }

        // Free up memory
        imagedestroy($sourceImage);
    }

    return $verifyFileName;
}
    public static function get_attachement_gallery($id)
    {
        global $database;

        // if ($limit) {
        //     $sqlget_entityId = "SELECT * FROM `" . TBL_GALLERY_ATTACHEMENT . "` WHERE galleryIdfk = $id ORDER By id ASC Limit 1";
        // } 
        // else {
            $sqlget_entityId = "SELECT * FROM `" . TBL_GALLERY_ATTACHEMENT . "` WHERE galleryIdfk = $id ORDER By id ASC ";
        // }

        $selResultentityId = $database->query($sqlget_entityId);
        $count = $database->num_rows($selResultentityId);

        // Base URL for attachments
        $base_url = IMAGE_BASE_PATH;

        $attachments = [];  // Initialize an array to hold the attachments

        if ($count > 0) {
            // Fetch multiple attachments using a while loop
            while ($row = $database->fetch_array($selResultentityId)) {
                // $path = $row['url'];
                $fileName = $row['imageName']; // Extract the file name from the URL

                // Create an array for each attachment with URL and file name
                $attachments[] = [
                    'url' => $base_url . $fileName,  // URL to the attachment
                    'id' => $row['id'],  // URL to the attachment
                ];
            }
        }

        return $attachments;  // Return the array of attachments
    }
      public static function get_attachement_gallery_property($id, $limit)
    {
        global $database;

        if ($limit) {
            $sqlget_entityId = "SELECT * FROM `tbl_property_gallery` WHERE masterId = $id ORDER By id ASC Limit 1";
        } else {
            $sqlget_entityId = "SELECT * FROM `tbl_property_gallery` WHERE masterId = $id ORDER By id ASC ";
        }

        $selResultentityId = $database->query($sqlget_entityId);
        $count = $database->num_rows($selResultentityId);

        // Base URL for attachments
        $base_url = IMAGE_BASE_PATH;

        $attachments = [];  // Initialize an array to hold the attachments

        if ($count > 0) {
            // Fetch multiple attachments using a while loop
            while ($row = $database->fetch_array($selResultentityId)) {
                // $path = $row['url'];
                $fileName = $row['imageName']; // Extract the file name from the URL

                // Create an array for each attachment with URL and file name
                $attachments[] = [
                    'url' => $base_url . $fileName,  // URL to the attachment
                    'id' => $row['id'],  // URL to the attachment
                ];
            }
        }

        return $attachments;  // Return the array of attachments
    }
}
