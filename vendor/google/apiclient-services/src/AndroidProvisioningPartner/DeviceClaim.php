<?php


namespace Google\Service\AndroidProvisioningPartner;

class DeviceClaim extends \Google\Model
{
  
  public const ADDITIONAL_SERVICE_ADDITIONAL_SERVICE_UNSPECIFIED = 'ADDITIONAL_SERVICE_UNSPECIFIED';
  
  public const ADDITIONAL_SERVICE_DEVICE_PROTECTION = 'DEVICE_PROTECTION';
  
  public const SECTION_TYPE_SECTION_TYPE_UNSPECIFIED = 'SECTION_TYPE_UNSPECIFIED';
  
  public const SECTION_TYPE_SECTION_TYPE_SIM_LOCK = 'SECTION_TYPE_SIM_LOCK';
  
  public const SECTION_TYPE_SECTION_TYPE_ZERO_TOUCH = 'SECTION_TYPE_ZERO_TOUCH';
  
  public $additionalService;
  
  public $googleWorkspaceCustomerId;
  
  public $ownerCompanyId;
  
  public $resellerId;
  
  public $sectionType;
  
  public $vacationModeExpireTime;
  
  public $vacationModeStartTime;

  
  public function setAdditionalService($additionalService)
  {
    $this->additionalService = $additionalService;
  }
  
  public function getAdditionalService()
  {
    return $this->additionalService;
  }
  
  public function setGoogleWorkspaceCustomerId($googleWorkspaceCustomerId)
  {
    $this->googleWorkspaceCustomerId = $googleWorkspaceCustomerId;
  }
  
  public function getGoogleWorkspaceCustomerId()
  {
    return $this->googleWorkspaceCustomerId;
  }
  
  public function setOwnerCompanyId($ownerCompanyId)
  {
    $this->ownerCompanyId = $ownerCompanyId;
  }
  
  public function getOwnerCompanyId()
  {
    return $this->ownerCompanyId;
  }
  
  public function setResellerId($resellerId)
  {
    $this->resellerId = $resellerId;
  }
  
  public function getResellerId()
  {
    return $this->resellerId;
  }
  
  public function setSectionType($sectionType)
  {
    $this->sectionType = $sectionType;
  }
  
  public function getSectionType()
  {
    return $this->sectionType;
  }
  
  public function setVacationModeExpireTime($vacationModeExpireTime)
  {
    $this->vacationModeExpireTime = $vacationModeExpireTime;
  }
  
  public function getVacationModeExpireTime()
  {
    return $this->vacationModeExpireTime;
  }
  
  public function setVacationModeStartTime($vacationModeStartTime)
  {
    $this->vacationModeStartTime = $vacationModeStartTime;
  }
  
  public function getVacationModeStartTime()
  {
    return $this->vacationModeStartTime;
  }
}


class_alias(DeviceClaim::class, 'Google_Service_AndroidProvisioningPartner_DeviceClaim');
