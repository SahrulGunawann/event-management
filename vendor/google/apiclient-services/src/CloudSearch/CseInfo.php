<?php


namespace Google\Service\CloudSearch;

class CseInfo extends \Google\Model
{
  
  public $cseDomain;
  
  public $wrappedKey;

  
  public function setCseDomain($cseDomain)
  {
    $this->cseDomain = $cseDomain;
  }
  
  public function getCseDomain()
  {
    return $this->cseDomain;
  }
  
  public function setWrappedKey($wrappedKey)
  {
    $this->wrappedKey = $wrappedKey;
  }
  
  public function getWrappedKey()
  {
    return $this->wrappedKey;
  }
}


class_alias(CseInfo::class, 'Google_Service_CloudSearch_CseInfo');
