<?php
class stringEncryption
{

  

  // encrypts the string
  public function encryptString($string, $salt)
  {
    //echo $string;exit;
    if(function_exists('mcrypt_encrypt')) {
         $encryptString = mcrypt_encrypt(MCRYPT_RIJNDAEL_256, $salt, $string, MCRYPT_MODE_ECB, mcrypt_create_iv(mcrypt_get_iv_size(MCRYPT_RIJNDAEL_256, MCRYPT_MODE_ECB), MCRYPT_RAND));
    } else {
        $encryptString = "mcrypt isn't loaded!";
    }
   

    echo $encryptString;exit;
  }

  // decrypt the string
  public function decryptString($string, $salt)
  {
    return mcrypt_decrypt(MCRYPT_RIJNDAEL_256, $salt, $string, MCRYPT_MODE_ECB, mcrypt_create_iv(mcrypt_get_iv_size(MCRYPT_RIJNDAEL_256, MCRYPT_MODE_ECB), MCRYPT_RAND));
  }

}