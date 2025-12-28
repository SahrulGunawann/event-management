<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1BatteryInfo extends \Google\Model
{
  
  public $designCapacity;
  
  public $designMinVoltage;
  protected $manufactureDateType = GoogleTypeDate::class;
  protected $manufactureDateDataType = '';
  
  public $manufacturer;
  
  public $serialNumber;
  
  public $technology;

  
  public function setDesignCapacity($designCapacity)
  {
    $this->designCapacity = $designCapacity;
  }
  
  public function getDesignCapacity()
  {
    return $this->designCapacity;
  }
  
  public function setDesignMinVoltage($designMinVoltage)
  {
    $this->designMinVoltage = $designMinVoltage;
  }
  
  public function getDesignMinVoltage()
  {
    return $this->designMinVoltage;
  }
  
  public function setManufactureDate(GoogleTypeDate $manufactureDate)
  {
    $this->manufactureDate = $manufactureDate;
  }
  
  public function getManufactureDate()
  {
    return $this->manufactureDate;
  }
  
  public function setManufacturer($manufacturer)
  {
    $this->manufacturer = $manufacturer;
  }
  
  public function getManufacturer()
  {
    return $this->manufacturer;
  }
  
  public function setSerialNumber($serialNumber)
  {
    $this->serialNumber = $serialNumber;
  }
  
  public function getSerialNumber()
  {
    return $this->serialNumber;
  }
  
  public function setTechnology($technology)
  {
    $this->technology = $technology;
  }
  
  public function getTechnology()
  {
    return $this->technology;
  }
}


class_alias(GoogleChromeManagementV1BatteryInfo::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1BatteryInfo');
