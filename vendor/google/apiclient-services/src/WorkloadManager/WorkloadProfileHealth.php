<?php


namespace Google\Service\WorkloadManager;

class WorkloadProfileHealth extends \Google\Collection
{
  protected $collection_key = 'componentHealthes';
  
  public $checkTime;
  protected $componentHealthesType = ComponentHealth::class;
  protected $componentHealthesDataType = 'array';
  
  public $state;

  
  public function setCheckTime($checkTime)
  {
    $this->checkTime = $checkTime;
  }
  
  public function getCheckTime()
  {
    return $this->checkTime;
  }
  
  public function setComponentHealthes($componentHealthes)
  {
    $this->componentHealthes = $componentHealthes;
  }
  
  public function getComponentHealthes()
  {
    return $this->componentHealthes;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(WorkloadProfileHealth::class, 'Google_Service_WorkloadManager_WorkloadProfileHealth');
