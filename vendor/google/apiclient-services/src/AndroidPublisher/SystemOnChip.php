<?php


namespace Google\Service\AndroidPublisher;

class SystemOnChip extends \Google\Model
{
  
  public $manufacturer;
  
  public $model;

  
  public function setManufacturer($manufacturer)
  {
    $this->manufacturer = $manufacturer;
  }
  
  public function getManufacturer()
  {
    return $this->manufacturer;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
}


class_alias(SystemOnChip::class, 'Google_Service_AndroidPublisher_SystemOnChip');
