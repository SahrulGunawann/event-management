<?php


namespace Google\Service\GKEHub;

class IdentityServiceGroupConfig extends \Google\Model
{
  
  public $baseDn;
  
  public $filter;
  
  public $idAttribute;

  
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
}


class_alias(IdentityServiceGroupConfig::class, 'Google_Service_GKEHub_IdentityServiceGroupConfig');
