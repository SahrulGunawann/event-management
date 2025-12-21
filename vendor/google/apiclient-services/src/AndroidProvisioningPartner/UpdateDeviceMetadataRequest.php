<?php


namespace Google\Service\AndroidProvisioningPartner;

class UpdateDeviceMetadataRequest extends \Google\Model
{
  protected $deviceMetadataType = DeviceMetadata::class;
  protected $deviceMetadataDataType = '';

  
  public function setDeviceMetadata(DeviceMetadata $deviceMetadata)
  {
    $this->deviceMetadata = $deviceMetadata;
  }
  
  public function getDeviceMetadata()
  {
    return $this->deviceMetadata;
  }
}


class_alias(UpdateDeviceMetadataRequest::class, 'Google_Service_AndroidProvisioningPartner_UpdateDeviceMetadataRequest');
