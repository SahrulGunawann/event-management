<?php


namespace Google\Service\VMwareEngine;

class StretchedClusterConfig extends \Google\Model
{
  
  public $preferredLocation;
  
  public $secondaryLocation;

  
  public function setPreferredLocation($preferredLocation)
  {
    $this->preferredLocation = $preferredLocation;
  }
  
  public function getPreferredLocation()
  {
    return $this->preferredLocation;
  }
  
  public function setSecondaryLocation($secondaryLocation)
  {
    $this->secondaryLocation = $secondaryLocation;
  }
  
  public function getSecondaryLocation()
  {
    return $this->secondaryLocation;
  }
}


class_alias(StretchedClusterConfig::class, 'Google_Service_VMwareEngine_StretchedClusterConfig');
