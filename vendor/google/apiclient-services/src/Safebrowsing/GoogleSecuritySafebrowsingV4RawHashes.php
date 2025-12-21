<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV4RawHashes extends \Google\Model
{
  
  public $prefixSize;
  
  public $rawHashes;

  
  public function setPrefixSize($prefixSize)
  {
    $this->prefixSize = $prefixSize;
  }
  
  public function getPrefixSize()
  {
    return $this->prefixSize;
  }
  
  public function setRawHashes($rawHashes)
  {
    $this->rawHashes = $rawHashes;
  }
  
  public function getRawHashes()
  {
    return $this->rawHashes;
  }
}


class_alias(GoogleSecuritySafebrowsingV4RawHashes::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV4RawHashes');
