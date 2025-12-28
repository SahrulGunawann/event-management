<?php


namespace Google\Service\Appengine;

class LocationMetadata extends \Google\Model
{
  
  public $flexibleEnvironmentAvailable;
  
  public $searchApiAvailable;
  
  public $standardEnvironmentAvailable;

  
  public function setFlexibleEnvironmentAvailable($flexibleEnvironmentAvailable)
  {
    $this->flexibleEnvironmentAvailable = $flexibleEnvironmentAvailable;
  }
  
  public function getFlexibleEnvironmentAvailable()
  {
    return $this->flexibleEnvironmentAvailable;
  }
  
  public function setSearchApiAvailable($searchApiAvailable)
  {
    $this->searchApiAvailable = $searchApiAvailable;
  }
  
  public function getSearchApiAvailable()
  {
    return $this->searchApiAvailable;
  }
  
  public function setStandardEnvironmentAvailable($standardEnvironmentAvailable)
  {
    $this->standardEnvironmentAvailable = $standardEnvironmentAvailable;
  }
  
  public function getStandardEnvironmentAvailable()
  {
    return $this->standardEnvironmentAvailable;
  }
}


class_alias(LocationMetadata::class, 'Google_Service_Appengine_LocationMetadata');
