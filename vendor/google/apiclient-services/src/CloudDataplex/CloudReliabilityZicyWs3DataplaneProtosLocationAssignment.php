<?php


namespace Google\Service\CloudDataplex;

class CloudReliabilityZicyWs3DataplaneProtosLocationAssignment extends \Google\Model
{
  
  public $location;
  
  public $locationType;

  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setLocationType($locationType)
  {
    $this->locationType = $locationType;
  }
  
  public function getLocationType()
  {
    return $this->locationType;
  }
}


class_alias(CloudReliabilityZicyWs3DataplaneProtosLocationAssignment::class, 'Google_Service_CloudDataplex_CloudReliabilityZicyWs3DataplaneProtosLocationAssignment');
