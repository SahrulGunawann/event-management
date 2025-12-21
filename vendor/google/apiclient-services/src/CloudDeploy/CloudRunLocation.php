<?php


namespace Google\Service\CloudDeploy;

class CloudRunLocation extends \Google\Model
{
  
  public $location;

  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
}


class_alias(CloudRunLocation::class, 'Google_Service_CloudDeploy_CloudRunLocation');
