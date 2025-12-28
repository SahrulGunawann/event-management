<?php


namespace Google\Service\Directory;

class PrinterModel extends \Google\Model
{
  
  public $displayName;
  
  public $makeAndModel;
  
  public $manufacturer;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setMakeAndModel($makeAndModel)
  {
    $this->makeAndModel = $makeAndModel;
  }
  
  public function getMakeAndModel()
  {
    return $this->makeAndModel;
  }
  
  public function setManufacturer($manufacturer)
  {
    $this->manufacturer = $manufacturer;
  }
  
  public function getManufacturer()
  {
    return $this->manufacturer;
  }
}


class_alias(PrinterModel::class, 'Google_Service_Directory_PrinterModel');
