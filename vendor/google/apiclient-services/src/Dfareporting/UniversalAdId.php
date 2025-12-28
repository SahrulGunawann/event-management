<?php


namespace Google\Service\Dfareporting;

class UniversalAdId extends \Google\Model
{
  public const REGISTRY_OTHER = 'OTHER';
  public const REGISTRY_AD_ID_OFFICIAL = 'AD_ID_OFFICIAL';
  public const REGISTRY_CLEARCAST = 'CLEARCAST';
  public const REGISTRY_DCM = 'DCM';
  public const REGISTRY_ARPP = 'ARPP';
  public const REGISTRY_CUSV = 'CUSV';
  
  public $registry;
  
  public $value;

  
  public function setRegistry($registry)
  {
    $this->registry = $registry;
  }
  
  public function getRegistry()
  {
    return $this->registry;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(UniversalAdId::class, 'Google_Service_Dfareporting_UniversalAdId');
