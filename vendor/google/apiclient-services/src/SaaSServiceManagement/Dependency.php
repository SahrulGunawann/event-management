<?php


namespace Google\Service\SaaSServiceManagement;

class Dependency extends \Google\Model
{
  
  public $alias;
  
  public $unitKind;

  
  public function setAlias($alias)
  {
    $this->alias = $alias;
  }
  
  public function getAlias()
  {
    return $this->alias;
  }
  
  public function setUnitKind($unitKind)
  {
    $this->unitKind = $unitKind;
  }
  
  public function getUnitKind()
  {
    return $this->unitKind;
  }
}


class_alias(Dependency::class, 'Google_Service_SaaSServiceManagement_Dependency');
