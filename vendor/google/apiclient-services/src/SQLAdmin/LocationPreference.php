<?php


namespace Google\Service\SQLAdmin;

class LocationPreference extends \Google\Model
{
  
  public $followGaeApplication;
  
  public $kind;
  
  public $secondaryZone;
  
  public $zone;

  
  public function setFollowGaeApplication($followGaeApplication)
  {
    $this->followGaeApplication = $followGaeApplication;
  }
  
  public function getFollowGaeApplication()
  {
    return $this->followGaeApplication;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setSecondaryZone($secondaryZone)
  {
    $this->secondaryZone = $secondaryZone;
  }
  
  public function getSecondaryZone()
  {
    return $this->secondaryZone;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(LocationPreference::class, 'Google_Service_SQLAdmin_LocationPreference');
