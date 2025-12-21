<?php


namespace Google\Service\Compute;

class DiskInstantiationConfig extends \Google\Model
{
  
  public const INSTANTIATE_FROM_ATTACH_READ_ONLY = 'ATTACH_READ_ONLY';
  
  public const INSTANTIATE_FROM_BLANK = 'BLANK';
  
  public const INSTANTIATE_FROM_CUSTOM_IMAGE = 'CUSTOM_IMAGE';
  
  public const INSTANTIATE_FROM_DEFAULT = 'DEFAULT';
  
  public const INSTANTIATE_FROM_DO_NOT_INCLUDE = 'DO_NOT_INCLUDE';
  
  public const INSTANTIATE_FROM_SOURCE_IMAGE = 'SOURCE_IMAGE';
  
  public const INSTANTIATE_FROM_SOURCE_IMAGE_FAMILY = 'SOURCE_IMAGE_FAMILY';
  
  public $autoDelete;
  
  public $customImage;
  
  public $deviceName;
  
  public $instantiateFrom;

  
  public function setAutoDelete($autoDelete)
  {
    $this->autoDelete = $autoDelete;
  }
  
  public function getAutoDelete()
  {
    return $this->autoDelete;
  }
  
  public function setCustomImage($customImage)
  {
    $this->customImage = $customImage;
  }
  
  public function getCustomImage()
  {
    return $this->customImage;
  }
  
  public function setDeviceName($deviceName)
  {
    $this->deviceName = $deviceName;
  }
  
  public function getDeviceName()
  {
    return $this->deviceName;
  }
  
  public function setInstantiateFrom($instantiateFrom)
  {
    $this->instantiateFrom = $instantiateFrom;
  }
  
  public function getInstantiateFrom()
  {
    return $this->instantiateFrom;
  }
}


class_alias(DiskInstantiationConfig::class, 'Google_Service_Compute_DiskInstantiationConfig');
