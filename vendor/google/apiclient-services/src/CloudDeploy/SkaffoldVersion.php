<?php


namespace Google\Service\CloudDeploy;

class SkaffoldVersion extends \Google\Model
{
  
  public $maintenanceModeTime;
  protected $supportEndDateType = Date::class;
  protected $supportEndDateDataType = '';
  
  public $supportExpirationTime;
  
  public $version;

  
  public function setMaintenanceModeTime($maintenanceModeTime)
  {
    $this->maintenanceModeTime = $maintenanceModeTime;
  }
  
  public function getMaintenanceModeTime()
  {
    return $this->maintenanceModeTime;
  }
  
  public function setSupportEndDate(Date $supportEndDate)
  {
    $this->supportEndDate = $supportEndDate;
  }
  
  public function getSupportEndDate()
  {
    return $this->supportEndDate;
  }
  
  public function setSupportExpirationTime($supportExpirationTime)
  {
    $this->supportExpirationTime = $supportExpirationTime;
  }
  
  public function getSupportExpirationTime()
  {
    return $this->supportExpirationTime;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(SkaffoldVersion::class, 'Google_Service_CloudDeploy_SkaffoldVersion');
