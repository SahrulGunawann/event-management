<?php


namespace Google\Service\CloudSearch;

class SearchQualityMetadata extends \Google\Model
{
  
  public $quality;

  public function setQuality($quality)
  {
    $this->quality = $quality;
  }
  public function getQuality()
  {
    return $this->quality;
  }
}


class_alias(SearchQualityMetadata::class, 'Google_Service_CloudSearch_SearchQualityMetadata');
