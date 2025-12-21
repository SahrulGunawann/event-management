<?php


namespace Google\Service\CloudDataplex;

class CloudReliabilityZicyWs3DataplaneProtosDirectLocationAssignment extends \Google\Collection
{
  protected $collection_key = 'location';
  protected $locationType = CloudReliabilityZicyWs3DataplaneProtosLocationAssignment::class;
  protected $locationDataType = 'array';

  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
}


class_alias(CloudReliabilityZicyWs3DataplaneProtosDirectLocationAssignment::class, 'Google_Service_CloudDataplex_CloudReliabilityZicyWs3DataplaneProtosDirectLocationAssignment');
