<?php


namespace Google\Service\CloudDeploy;

class RolloutRestriction extends \Google\Collection
{
  protected $collection_key = 'invokers';
  
  public $actions;
  
  public $id;
  
  public $invokers;
  protected $timeWindowsType = TimeWindows::class;
  protected $timeWindowsDataType = '';

  
  public function setActions($actions)
  {
    $this->actions = $actions;
  }
  
  public function getActions()
  {
    return $this->actions;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInvokers($invokers)
  {
    $this->invokers = $invokers;
  }
  
  public function getInvokers()
  {
    return $this->invokers;
  }
  
  public function setTimeWindows(TimeWindows $timeWindows)
  {
    $this->timeWindows = $timeWindows;
  }
  
  public function getTimeWindows()
  {
    return $this->timeWindows;
  }
}


class_alias(RolloutRestriction::class, 'Google_Service_CloudDeploy_RolloutRestriction');
