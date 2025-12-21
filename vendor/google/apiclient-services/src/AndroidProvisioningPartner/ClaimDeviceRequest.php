<?php


namespace Google\Service\AndroidProvisioningPartner;

class ClaimDeviceRequest extends \Google\Model
{
  
  public const SECTION_TYPE_SECTION_TYPE_UNSPECIFIED = 'SECTION_TYPE_UNSPECIFIED';
  
  public const SECTION_TYPE_SECTION_TYPE_SIM_LOCK = 'SECTION_TYPE_SIM_LOCK';
  
  public const SECTION_TYPE_SECTION_TYPE_ZERO_TOUCH = 'SECTION_TYPE_ZERO_TOUCH';
  
  public $configurationId;
  
  public $customerId;
  protected $deviceIdentifierType = DeviceIdentifier::class;
  protected $deviceIdentifierDataType = '';
  protected $deviceMetadataType = DeviceMetadata::class;
  protected $deviceMetadataDataType = '';
  
  public $googleWorkspaceCustomerId;
  
  public $preProvisioningToken;
  
  public $sectionType;
  
  public $simlockProfileId;

  
  public function setConfigurationId($configurationId)
  {
    $this->configurationId = $configurationId;
  }
  
  public function getConfigurationId()
  {
    return $this->configurationId;
  }
  
  public function setCustomerId($customerId)
  {
    $this->customerId = $customerId;
  }
  
  public function getCustomerId()
  {
    return $this->customerId;
  }
  
  public function setDeviceIdentifier(DeviceIdentifier $deviceIdentifier)
  {
    $this->deviceIdentifier = $deviceIdentifier;
  }
  
  public function getDeviceIdentifier()
  {
    return $this->deviceIdentifier;
  }
  
  public function setDeviceMetadata(DeviceMetadata $deviceMetadata)
  {
    $this->deviceMetadata = $deviceMetadata;
  }
  
  public function getDeviceMetadata()
  {
    return $this->deviceMetadata;
  }
  
  public function setGoogleWorkspaceCustomerId($googleWorkspaceCustomerId)
  {
    $this->googleWorkspaceCustomerId = $googleWorkspaceCustomerId;
  }
  
  public function getGoogleWorkspaceCustomerId()
  {
    return $this->googleWorkspaceCustomerId;
  }
  
  public function setPreProvisioningToken($preProvisioningToken)
  {
    $this->preProvisioningToken = $preProvisioningToken;
  }
  
  public function getPreProvisioningToken()
  {
    return $this->preProvisioningToken;
  }
  
  public function setSectionType($sectionType)
  {
    $this->sectionType = $sectionType;
  }
  
  public function getSectionType()
  {
    return $this->sectionType;
  }
  
  public function setSimlockProfileId($simlockProfileId)
  {
    $this->simlockProfileId = $simlockProfileId;
  }
  
  public function getSimlockProfileId()
  {
    return $this->simlockProfileId;
  }
}


class_alias(ClaimDeviceRequest::class, 'Google_Service_AndroidProvisioningPartner_ClaimDeviceRequest');
