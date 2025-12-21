<?php


namespace Google\Service\Networkconnectivity;

class LocationMetadata extends \Google\Collection
{
  protected $collection_key = 'locationFeatures';
  
  public $locationFeatures;

  
  public function setLocationFeatures($locationFeatures)
  {
    $this->locationFeatures = $locationFeatures;
  }
  
  public function getLocationFeatures()
  {
    return $this->locationFeatures;
  }
}


class_alias(LocationMetadata::class, 'Google_Service_Networkconnectivity_LocationMetadata');
