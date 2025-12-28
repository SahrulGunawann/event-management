<?php


namespace Google\Service\AndroidProvisioningPartner;

class UnclaimDeviceRequest extends \Google\Model
{
  
  public const SECTION_TYPE_SECTION_TYPE_UNSPECIFIED = 'SECTION_TYPE_UNSPECIFIED';
  
  public const SECTION_TYPE_SECTION_TYPE_SIM_LOCK = 'SECTION_TYPE_SIM_LOCK';
  
  public const SECTION_TYPE_SECTION_TYPE_ZERO_TOUCH = 'SECTION_TYPE_ZERO_TOUCH';
  
  public $deviceId;
  protected $deviceIdentifierType = DeviceIdentifier::class;
  protected $deviceIdentifierDataType = '';
  
  public $sectionType;
  
  public $vacationModeDays;
  
  public $vacationModeExpireTime;

  
  public function setDeviceId($deviceId)
  {
    $this->deviceId = $deviceId;
  }
  
  public function getDeviceId()
  {
    return $this->deviceId;
  }
  
  public function setDeviceIdentifier(DeviceIdentifier $deviceIdentifier)
  {
    $this->deviceIdentifier = $deviceIdentifier;
  }
  
  public function getDeviceIdentifier()
  {
    return $this->deviceIdentifier;
  }
  
  public function setSectionType($sectionType)
  {
    $this->sectionType = $sectionType;
  }
  
  public function getSectionType()
  {
    return $this->sectionType;
  }
  
  public function setVacationModeDays($vacationModeDays)
  {
    $this->vacationModeDays = $vacationModeDays;
  }
  
  public function getVacationModeDays()
  {
    return $this->vacationModeDays;
  }
  
  public function setVacationModeExpireTime($vacationModeExpireTime)
  {
    $this->vacationModeExpireTime = $vacationModeExpireTime;
  }
  
  public function getVacationModeExpireTime()
  {
    return $this->vacationModeExpireTime;
  }
}


class_alias(UnclaimDeviceRequest::class, 'Google_Service_AndroidProvisioningPartner_UnclaimDeviceRequest');
