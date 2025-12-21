<?php


namespace Google\Service\WorkloadManager;

class ComponentHealth extends \Google\Collection
{
  protected $collection_key = 'subComponentHealthes';
  
  public $component;
  protected $componentHealthChecksType = HealthCheck::class;
  protected $componentHealthChecksDataType = 'array';
  
  public $componentHealthType;
  
  public $isRequired;
  
  public $state;
  protected $subComponentHealthesType = ComponentHealth::class;
  protected $subComponentHealthesDataType = 'array';

  
  public function setComponent($component)
  {
    $this->component = $component;
  }
  
  public function getComponent()
  {
    return $this->component;
  }
  
  public function setComponentHealthChecks($componentHealthChecks)
  {
    $this->componentHealthChecks = $componentHealthChecks;
  }
  
  public function getComponentHealthChecks()
  {
    return $this->componentHealthChecks;
  }
  
  public function setComponentHealthType($componentHealthType)
  {
    $this->componentHealthType = $componentHealthType;
  }
  
  public function getComponentHealthType()
  {
    return $this->componentHealthType;
  }
  
  public function setIsRequired($isRequired)
  {
    $this->isRequired = $isRequired;
  }
  
  public function getIsRequired()
  {
    return $this->isRequired;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSubComponentHealthes($subComponentHealthes)
  {
    $this->subComponentHealthes = $subComponentHealthes;
  }
  
  public function getSubComponentHealthes()
  {
    return $this->subComponentHealthes;
  }
}


class_alias(ComponentHealth::class, 'Google_Service_WorkloadManager_ComponentHealth');
