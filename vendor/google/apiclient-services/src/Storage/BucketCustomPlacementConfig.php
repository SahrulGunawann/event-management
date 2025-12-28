<?php


namespace Google\Service\Storage;

class BucketCustomPlacementConfig extends \Google\Collection
{
  protected $collection_key = 'dataLocations';
  
  public $dataLocations;

  
  public function setDataLocations($dataLocations)
  {
    $this->dataLocations = $dataLocations;
  }
  
  public function getDataLocations()
  {
    return $this->dataLocations;
  }
}


class_alias(BucketCustomPlacementConfig::class, 'Google_Service_Storage_BucketCustomPlacementConfig');
