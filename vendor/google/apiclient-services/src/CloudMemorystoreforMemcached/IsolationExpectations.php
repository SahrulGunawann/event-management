<?php


namespace Google\Service\CloudMemorystoreforMemcached;

class IsolationExpectations extends \Google\Model
{
  protected $requirementOverrideType = RequirementOverride::class;
  protected $requirementOverrideDataType = '';
  
  public $ziOrgPolicy;
  
  public $ziRegionPolicy;
  
  public $ziRegionState;
  
  public $zoneIsolation;
  
  public $zoneSeparation;
  
  public $zsOrgPolicy;
  
  public $zsRegionState;

  
  public function setRequirementOverride(RequirementOverride $requirementOverride)
  {
    $this->requirementOverride = $requirementOverride;
  }
  
  public function getRequirementOverride()
  {
    return $this->requirementOverride;
  }
  
  public function setZiOrgPolicy($ziOrgPolicy)
  {
    $this->ziOrgPolicy = $ziOrgPolicy;
  }
  
  public function getZiOrgPolicy()
  {
    return $this->ziOrgPolicy;
  }
  
  public function setZiRegionPolicy($ziRegionPolicy)
  {
    $this->ziRegionPolicy = $ziRegionPolicy;
  }
  
  public function getZiRegionPolicy()
  {
    return $this->ziRegionPolicy;
  }
  
  public function setZiRegionState($ziRegionState)
  {
    $this->ziRegionState = $ziRegionState;
  }
  
  public function getZiRegionState()
  {
    return $this->ziRegionState;
  }
  
  public function setZoneIsolation($zoneIsolation)
  {
    $this->zoneIsolation = $zoneIsolation;
  }
  
  public function getZoneIsolation()
  {
    return $this->zoneIsolation;
  }
  
  public function setZoneSeparation($zoneSeparation)
  {
    $this->zoneSeparation = $zoneSeparation;
  }
  
  public function getZoneSeparation()
  {
    return $this->zoneSeparation;
  }
  
  public function setZsOrgPolicy($zsOrgPolicy)
  {
    $this->zsOrgPolicy = $zsOrgPolicy;
  }
  
  public function getZsOrgPolicy()
  {
    return $this->zsOrgPolicy;
  }
  
  public function setZsRegionState($zsRegionState)
  {
    $this->zsRegionState = $zsRegionState;
  }
  
  public function getZsRegionState()
  {
    return $this->zsRegionState;
  }
}


class_alias(IsolationExpectations::class, 'Google_Service_CloudMemorystoreforMemcached_IsolationExpectations');
