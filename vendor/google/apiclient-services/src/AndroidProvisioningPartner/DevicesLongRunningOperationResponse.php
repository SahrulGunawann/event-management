<?php


namespace Google\Service\AndroidProvisioningPartner;

class DevicesLongRunningOperationResponse extends \Google\Collection
{
  protected $collection_key = 'perDeviceStatus';
  protected $perDeviceStatusType = OperationPerDevice::class;
  protected $perDeviceStatusDataType = 'array';
  
  public $successCount;

  
  public function setPerDeviceStatus($perDeviceStatus)
  {
    $this->perDeviceStatus = $perDeviceStatus;
  }
  
  public function getPerDeviceStatus()
  {
    return $this->perDeviceStatus;
  }
  
  public function setSuccessCount($successCount)
  {
    $this->successCount = $successCount;
  }
  
  public function getSuccessCount()
  {
    return $this->successCount;
  }
}


class_alias(DevicesLongRunningOperationResponse::class, 'Google_Service_AndroidProvisioningPartner_DevicesLongRunningOperationResponse');
