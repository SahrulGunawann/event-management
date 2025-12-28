<?php


namespace Google\Service\Storage;

class BucketStorageLayoutCustomPlacementConfig extends \Google\Collection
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


class_alias(BucketStorageLayoutCustomPlacementConfig::class, 'Google_Service_Storage_BucketStorageLayoutCustomPlacementConfig');
