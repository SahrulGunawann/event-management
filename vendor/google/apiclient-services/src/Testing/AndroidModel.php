<?php


namespace Google\Service\Testing;

class AndroidModel extends \Google\Collection
{
  
  public const FORM_DEVICE_FORM_UNSPECIFIED = 'DEVICE_FORM_UNSPECIFIED';
  
  public const FORM_VIRTUAL = 'VIRTUAL';
  
  public const FORM_PHYSICAL = 'PHYSICAL';
  
  public const FORM_EMULATOR = 'EMULATOR';
  
  public const FORM_FACTOR_DEVICE_FORM_FACTOR_UNSPECIFIED = 'DEVICE_FORM_FACTOR_UNSPECIFIED';
  
  public const FORM_FACTOR_PHONE = 'PHONE';
  
  public const FORM_FACTOR_TABLET = 'TABLET';
  
  public const FORM_FACTOR_WEARABLE = 'WEARABLE';
  
  public const FORM_FACTOR_TV = 'TV';
  
  public const FORM_FACTOR_AUTOMOTIVE = 'AUTOMOTIVE';
  
  public const FORM_FACTOR_DESKTOP = 'DESKTOP';
  
  public const FORM_FACTOR_XR = 'XR';
  protected $collection_key = 'tags';
  
  public $accessDeniedReasons;
  
  public $brand;
  
  public $codename;
  
  public $form;
  
  public $formFactor;
  
  public $id;
  protected $labInfoType = LabInfo::class;
  protected $labInfoDataType = '';
  
  public $lowFpsVideoRecording;
  
  public $manufacturer;
  
  public $name;
  protected $perVersionInfoType = PerAndroidVersionInfo::class;
  protected $perVersionInfoDataType = 'array';
  
  public $screenDensity;
  
  public $screenX;
  
  public $screenY;
  
  public $supportedAbis;
  
  public $supportedVersionIds;
  
  public $tags;
  
  public $thumbnailUrl;

  
  public function setAccessDeniedReasons($accessDeniedReasons)
  {
    $this->accessDeniedReasons = $accessDeniedReasons;
  }
  
  public function getAccessDeniedReasons()
  {
    return $this->accessDeniedReasons;
  }
  
  public function setBrand($brand)
  {
    $this->brand = $brand;
  }
  
  public function getBrand()
  {
    return $this->brand;
  }
  
  public function setCodename($codename)
  {
    $this->codename = $codename;
  }
  
  public function getCodename()
  {
    return $this->codename;
  }
  
  public function setForm($form)
  {
    $this->form = $form;
  }
  
  public function getForm()
  {
    return $this->form;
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
  
  public function setLabInfo(LabInfo $labInfo)
  {
    $this->labInfo = $labInfo;
  }
  
  public function getLabInfo()
  {
    return $this->labInfo;
  }
  
  public function setLowFpsVideoRecording($lowFpsVideoRecording)
  {
    $this->lowFpsVideoRecording = $lowFpsVideoRecording;
  }
  
  public function getLowFpsVideoRecording()
  {
    return $this->lowFpsVideoRecording;
  }
  
  public function setManufacturer($manufacturer)
  {
    $this->manufacturer = $manufacturer;
  }
  
  public function getManufacturer()
  {
    return $this->manufacturer;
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
  
  public function setSupportedAbis($supportedAbis)
  {
    $this->supportedAbis = $supportedAbis;
  }
  
  public function getSupportedAbis()
  {
    return $this->supportedAbis;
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
  
  public function setThumbnailUrl($thumbnailUrl)
  {
    $this->thumbnailUrl = $thumbnailUrl;
  }
  
  public function getThumbnailUrl()
  {
    return $this->thumbnailUrl;
  }
}


class_alias(AndroidModel::class, 'Google_Service_Testing_AndroidModel');
