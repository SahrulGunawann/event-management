<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1DisplayDevice extends \Google\Model
{
  
  public $displayHeightMm;
  
  public $displayName;
  
  public $displayWidthMm;
  
  public $edidVersion;
  
  public $internal;
  
  public $manufactureYear;
  
  public $manufacturerId;
  
  public $modelId;
  
  public $serialNumber;

  
  public function setDisplayHeightMm($displayHeightMm)
  {
    $this->displayHeightMm = $displayHeightMm;
  }
  
  public function getDisplayHeightMm()
  {
    return $this->displayHeightMm;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDisplayWidthMm($displayWidthMm)
  {
    $this->displayWidthMm = $displayWidthMm;
  }
  
  public function getDisplayWidthMm()
  {
    return $this->displayWidthMm;
  }
  
  public function setEdidVersion($edidVersion)
  {
    $this->edidVersion = $edidVersion;
  }
  
  public function getEdidVersion()
  {
    return $this->edidVersion;
  }
  
  public function setInternal($internal)
  {
    $this->internal = $internal;
  }
  
  public function getInternal()
  {
    return $this->internal;
  }
  
  public function setManufactureYear($manufactureYear)
  {
    $this->manufactureYear = $manufactureYear;
  }
  
  public function getManufactureYear()
  {
    return $this->manufactureYear;
  }
  
  public function setManufacturerId($manufacturerId)
  {
    $this->manufacturerId = $manufacturerId;
  }
  
  public function getManufacturerId()
  {
    return $this->manufacturerId;
  }
  
  public function setModelId($modelId)
  {
    $this->modelId = $modelId;
  }
  
  public function getModelId()
  {
    return $this->modelId;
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


class_alias(GoogleChromeManagementV1DisplayDevice::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1DisplayDevice');
