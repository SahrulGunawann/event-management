<?php


namespace Google\Service\AndroidProvisioningPartner;

class UpdateMetadataArguments extends \Google\Model
{
  
  public $deviceId;
  protected $deviceIdentifierType = DeviceIdentifier::class;
  protected $deviceIdentifierDataType = '';
  protected $deviceMetadataType = DeviceMetadata::class;
  protected $deviceMetadataDataType = '';

  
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
  
  public function setDeviceMetadata(DeviceMetadata $deviceMetadata)
  {
    $this->deviceMetadata = $deviceMetadata;
  }
  
  public function getDeviceMetadata()
  {
    return $this->deviceMetadata;
  }
}


class_alias(UpdateMetadataArguments::class, 'Google_Service_AndroidProvisioningPartner_UpdateMetadataArguments');
