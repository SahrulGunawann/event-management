<?php


namespace Google\Service\AndroidProvisioningPartner;

class DeviceIdentifier extends \Google\Model
{
  
  public const DEVICE_TYPE_DEVICE_TYPE_UNSPECIFIED = 'DEVICE_TYPE_UNSPECIFIED';
  
  public const DEVICE_TYPE_DEVICE_TYPE_ANDROID = 'DEVICE_TYPE_ANDROID';
  
  public const DEVICE_TYPE_DEVICE_TYPE_CHROME_OS = 'DEVICE_TYPE_CHROME_OS';
  
  public $chromeOsAttestedDeviceId;
  
  public $deviceType;
  
  public $imei;
  
  public $imei2;
  
  public $manufacturer;
  
  public $meid;
  
  public $meid2;
  
  public $model;
  
  public $serialNumber;

  
  public function setChromeOsAttestedDeviceId($chromeOsAttestedDeviceId)
  {
    $this->chromeOsAttestedDeviceId = $chromeOsAttestedDeviceId;
  }
  
  public function getChromeOsAttestedDeviceId()
  {
    return $this->chromeOsAttestedDeviceId;
  }
  
  public function setDeviceType($deviceType)
  {
    $this->deviceType = $deviceType;
  }
  
  public function getDeviceType()
  {
    return $this->deviceType;
  }
  
  public function setImei($imei)
  {
    $this->imei = $imei;
  }
  
  public function getImei()
  {
    return $this->imei;
  }
  
  public function setImei2($imei2)
  {
    $this->imei2 = $imei2;
  }
  
  public function getImei2()
  {
    return $this->imei2;
  }
  
  public function setManufacturer($manufacturer)
  {
    $this->manufacturer = $manufacturer;
  }
  
  public function getManufacturer()
  {
    return $this->manufacturer;
  }
  
  public function setMeid($meid)
  {
    $this->meid = $meid;
  }
  
  public function getMeid()
  {
    return $this->meid;
  }
  
  public function setMeid2($meid2)
  {
    $this->meid2 = $meid2;
  }
  
  public function getMeid2()
  {
    return $this->meid2;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
  
  public function setSerialNumber($serialNumber)
  {
    $this->serialNumber = $serialNumber;
  }
  
  public function getSerialNumber()
  {
    return $this->serialNumber;
  }
}


class_alias(DeviceIdentifier::class, 'Google_Service_AndroidProvisioningPartner_DeviceIdentifier');
