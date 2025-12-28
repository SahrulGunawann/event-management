<?php


namespace Google\Service\Games;

class Instance extends \Google\Model
{
  
  public const PLATFORM_TYPE_ANDROID = 'ANDROID';
  
  public const PLATFORM_TYPE_IOS = 'IOS';
  
  public const PLATFORM_TYPE_WEB_APP = 'WEB_APP';
  
  public $acquisitionUri;
  protected $androidInstanceType = InstanceAndroidDetails::class;
  protected $androidInstanceDataType = '';
  protected $iosInstanceType = InstanceIosDetails::class;
  protected $iosInstanceDataType = '';
  
  public $kind;
  
  public $name;
  
  public $platformType;
  
  public $realtimePlay;
  
  public $turnBasedPlay;
  protected $webInstanceType = InstanceWebDetails::class;
  protected $webInstanceDataType = '';

  
  public function setAcquisitionUri($acquisitionUri)
  {
    $this->acquisitionUri = $acquisitionUri;
  }
  
  public function getAcquisitionUri()
  {
    return $this->acquisitionUri;
  }
  
  public function setAndroidInstance(InstanceAndroidDetails $androidInstance)
  {
    $this->androidInstance = $androidInstance;
  }
  
  public function getAndroidInstance()
  {
    return $this->androidInstance;
  }
  
  public function setIosInstance(InstanceIosDetails $iosInstance)
  {
    $this->iosInstance = $iosInstance;
  }
  
  public function getIosInstance()
  {
    return $this->iosInstance;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPlatformType($platformType)
  {
    $this->platformType = $platformType;
  }
  
  public function getPlatformType()
  {
    return $this->platformType;
  }
  
  public function setRealtimePlay($realtimePlay)
  {
    $this->realtimePlay = $realtimePlay;
  }
  
  public function getRealtimePlay()
  {
    return $this->realtimePlay;
  }
  
  public function setTurnBasedPlay($turnBasedPlay)
  {
    $this->turnBasedPlay = $turnBasedPlay;
  }
  
  public function getTurnBasedPlay()
  {
    return $this->turnBasedPlay;
  }
  
  public function setWebInstance(InstanceWebDetails $webInstance)
  {
    $this->webInstance = $webInstance;
  }
  
  public function getWebInstance()
  {
    return $this->webInstance;
  }
}


class_alias(Instance::class, 'Google_Service_Games_Instance');
