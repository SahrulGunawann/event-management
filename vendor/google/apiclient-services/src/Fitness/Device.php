<?php


namespace Google\Service\Fitness;

class Device extends \Google\Model
{
  
  public const TYPE_unknown = 'unknown';
  
  public const TYPE_phone = 'phone';
  
  public const TYPE_tablet = 'tablet';
  
  public const TYPE_watch = 'watch';
  
  public const TYPE_chestStrap = 'chestStrap';
  
  public const TYPE_scale = 'scale';
  
  public const TYPE_headMounted = 'headMounted';
  
  public const TYPE_smartDisplay = 'smartDisplay';
  
  public $manufacturer;
  
  public $model;
  
  public $type;
  
  public $uid;
  
  public $version;

  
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
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(Device::class, 'Google_Service_Fitness_Device');
