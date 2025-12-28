<?php


namespace Google\Service\Batch;

class LocationPolicy extends \Google\Collection
{
  protected $collection_key = 'allowedLocations';
  
  public $allowedLocations;

  
  public function setAllowedLocations($allowedLocations)
  {
    $this->allowedLocations = $allowedLocations;
  }
  
  public function getAllowedLocations()
  {
    return $this->allowedLocations;
  }
}


class_alias(LocationPolicy::class, 'Google_Service_Batch_LocationPolicy');
