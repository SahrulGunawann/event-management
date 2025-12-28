<?php


namespace Google\Service\Safebrowsing;

class RawHashes extends \Google\Model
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


class_alias(RawHashes::class, 'Google_Service_Safebrowsing_RawHashes');
