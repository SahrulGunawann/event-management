<?php


namespace Google\Service\Safebrowsing;

class Checksum extends \Google\Model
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


class_alias(Checksum::class, 'Google_Service_Safebrowsing_Checksum');
