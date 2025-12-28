<?php


namespace Google\Service\SaaSServiceManagement;

class UnitDependency extends \Google\Model
{
  
  public $alias;
  
  public $unit;

  
  public function setAlias($alias)
  {
    $this->alias = $alias;
  }
  
  public function getAlias()
  {
    return $this->alias;
  }
  
  public function setUnit($unit)
  {
    $this->unit = $unit;
  }
  
  public function getUnit()
  {
    return $this->unit;
  }
}


class_alias(UnitDependency::class, 'Google_Service_SaaSServiceManagement_UnitDependency');
