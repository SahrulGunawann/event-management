<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV4RawIndices extends \Google\Collection
{
  protected $collection_key = 'indices';
  
  public $indices;

  
  public function setIndices($indices)
  {
    $this->indices = $indices;
  }
  
  public function getIndices()
  {
    return $this->indices;
  }
}


class_alias(GoogleSecuritySafebrowsingV4RawIndices::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV4RawIndices');
