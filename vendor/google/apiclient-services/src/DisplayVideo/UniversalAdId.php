<?php


namespace Google\Service\DisplayVideo;

class UniversalAdId extends \Google\Model
{
  
  public const REGISTRY_UNIVERSAL_AD_REGISTRY_UNSPECIFIED = 'UNIVERSAL_AD_REGISTRY_UNSPECIFIED';
  
  public const REGISTRY_UNIVERSAL_AD_REGISTRY_OTHER = 'UNIVERSAL_AD_REGISTRY_OTHER';
  
  public const REGISTRY_UNIVERSAL_AD_REGISTRY_AD_ID = 'UNIVERSAL_AD_REGISTRY_AD_ID';
  
  public const REGISTRY_UNIVERSAL_AD_REGISTRY_CLEARCAST = 'UNIVERSAL_AD_REGISTRY_CLEARCAST';
  
  public const REGISTRY_UNIVERSAL_AD_REGISTRY_DV360 = 'UNIVERSAL_AD_REGISTRY_DV360';
  
  public const REGISTRY_UNIVERSAL_AD_REGISTRY_CM = 'UNIVERSAL_AD_REGISTRY_CM';
  
  public $id;
  
  public $registry;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setRegistry($registry)
  {
    $this->registry = $registry;
  }
  
  public function getRegistry()
  {
    return $this->registry;
  }
}


class_alias(UniversalAdId::class, 'Google_Service_DisplayVideo_UniversalAdId');
