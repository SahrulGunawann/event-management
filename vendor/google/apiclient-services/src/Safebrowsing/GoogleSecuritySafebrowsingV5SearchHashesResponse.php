<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV5SearchHashesResponse extends \Google\Collection
{
  protected $collection_key = 'fullHashes';
  
  public $cacheDuration;
  protected $fullHashesType = GoogleSecuritySafebrowsingV5FullHash::class;
  protected $fullHashesDataType = 'array';

  
  public function setCacheDuration($cacheDuration)
  {
    $this->cacheDuration = $cacheDuration;
  }
  
  public function getCacheDuration()
  {
    return $this->cacheDuration;
  }
  
  public function setFullHashes($fullHashes)
  {
    $this->fullHashes = $fullHashes;
  }
  
  public function getFullHashes()
  {
    return $this->fullHashes;
  }
}


class_alias(GoogleSecuritySafebrowsingV5SearchHashesResponse::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV5SearchHashesResponse');
