<?php


namespace Google\Service\Testing;

class IosModel extends \Google\Collection
{
  
  public const FORM_FACTOR_DEVICE_FORM_FACTOR_UNSPECIFIED = 'DEVICE_FORM_FACTOR_UNSPECIFIED';
  
  public const FORM_FACTOR_PHONE = 'PHONE';
  
  public const FORM_FACTOR_TABLET = 'TABLET';
  
  public const FORM_FACTOR_WEARABLE = 'WEARABLE';
  
  public const FORM_FACTOR_TV = 'TV';
  
  public const FORM_FACTOR_AUTOMOTIVE = 'AUTOMOTIVE';
  
  public const FORM_FACTOR_DESKTOP = 'DESKTOP';
  
  public const FORM_FACTOR_XR = 'XR';
  protected $collection_key = 'tags';
  
  public $deviceCapabilities;
  
  public $formFactor;
  
  public $id;
  
  public $name;
  protected $perVersionInfoType = PerIosVersionInfo::class;
  protected $perVersionInfoDataType = 'array';
  
  public $screenDensity;
  
  public $screenX;
  
  public $screenY;
  
  public $supportedVersionIds;
  
  public $tags;

  
  public function setDeviceCapabilities($deviceCapabilities)
  {
    $this->deviceCapabilities = $deviceCapabilities;
  }
  
  public function getDeviceCapabilities()
  {
    return $this->deviceCapabilities;
  }
  
  public function setFormFactor($formFactor)
  {
    $this->formFactor = $formFactor;
  }
  
  public function getFormFactor()
  {
    return $this->formFactor;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPerVersionInfo($perVersionInfo)
  {
    $this->perVersionInfo = $perVersionInfo;
  }
  
  public function getPerVersionInfo()
  {
    return $this->perVersionInfo;
  }
  
  public function setScreenDensity($screenDensity)
  {
    $this->screenDensity = $screenDensity;
  }
  
  public function getScreenDensity()
  {
    return $this->screenDensity;
  }
  
  public function setScreenX($screenX)
  {
    $this->screenX = $screenX;
  }
  
  public function getScreenX()
  {
    return $this->screenX;
  }
  
  public function setScreenY($screenY)
  {
    $this->screenY = $screenY;
  }
  
  public function getScreenY()
  {
    return $this->screenY;
  }
  
  public function setSupportedVersionIds($supportedVersionIds)
  {
    $this->supportedVersionIds = $supportedVersionIds;
  }
  
  public function getSupportedVersionIds()
  {
    return $this->supportedVersionIds;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(IosModel::class, 'Google_Service_Testing_IosModel');
