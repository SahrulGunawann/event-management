<?php


namespace Google\Service\FirebaseDynamicLinks;

class Suffix extends \Google\Model
{
  
  public const OPTION_OPTION_UNSPECIFIED = 'OPTION_UNSPECIFIED';
  
  public const OPTION_UNGUESSABLE = 'UNGUESSABLE';
  
  public const OPTION_SHORT = 'SHORT';
  
  public const OPTION_CUSTOM = 'CUSTOM';
  
  public $customSuffix;
  
  public $option;

  
  public function setCustomSuffix($customSuffix)
  {
    $this->customSuffix = $customSuffix;
  }
  
  public function getCustomSuffix()
  {
    return $this->customSuffix;
  }
  
  public function setOption($option)
  {
    $this->option = $option;
  }
  
  public function getOption()
  {
    return $this->option;
  }
}


class_alias(Suffix::class, 'Google_Service_FirebaseDynamicLinks_Suffix');
