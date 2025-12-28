<?php


namespace Google\Service\GKEHub;

class IdentityServiceUserConfig extends \Google\Model
{
  
  public $baseDn;
  
  public $filter;
  
  public $idAttribute;
  
  public $loginAttribute;

  
  public function setBaseDn($baseDn)
  {
    $this->baseDn = $baseDn;
  }
  
  public function getBaseDn()
  {
    return $this->baseDn;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setIdAttribute($idAttribute)
  {
    $this->idAttribute = $idAttribute;
  }
  
  public function getIdAttribute()
  {
    return $this->idAttribute;
  }
  
  public function setLoginAttribute($loginAttribute)
  {
    $this->loginAttribute = $loginAttribute;
  }
  
  public function getLoginAttribute()
  {
    return $this->loginAttribute;
  }
}


class_alias(IdentityServiceUserConfig::class, 'Google_Service_GKEHub_IdentityServiceUserConfig');
