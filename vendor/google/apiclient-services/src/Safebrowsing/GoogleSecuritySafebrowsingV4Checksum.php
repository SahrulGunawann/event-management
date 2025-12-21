<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV4Checksum extends \Google\Model
{
  
  public $sha256;

  
  public function setSha256($sha256)
  {
    $this->sha256 = $sha256;
  }
  
  public function getSha256()
  {
    return $this->sha256;
  }
}


class_alias(GoogleSecuritySafebrowsingV4Checksum::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV4Checksum');
