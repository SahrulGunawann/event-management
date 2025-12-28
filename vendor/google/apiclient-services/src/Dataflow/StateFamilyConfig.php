<?php


namespace Google\Service\Dataflow;

class StateFamilyConfig extends \Google\Model
{
  
  public $isRead;
  
  public $stateFamily;

  
  public function setIsRead($isRead)
  {
    $this->isRead = $isRead;
  }
  
  public function getIsRead()
  {
    return $this->isRead;
  }
  
  public function setStateFamily($stateFamily)
  {
    $this->stateFamily = $stateFamily;
  }
  
  public function getStateFamily()
  {
    return $this->stateFamily;
  }
}


class_alias(StateFamilyConfig::class, 'Google_Service_Dataflow_StateFamilyConfig');
