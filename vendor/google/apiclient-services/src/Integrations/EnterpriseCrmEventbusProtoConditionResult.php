<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoConditionResult extends \Google\Model
{
  
  public $currentTaskNumber;
  
  public $nextTaskNumber;
  
  public $result;

  
  public function setCurrentTaskNumber($currentTaskNumber)
  {
    $this->currentTaskNumber = $currentTaskNumber;
  }
  
  public function getCurrentTaskNumber()
  {
    return $this->currentTaskNumber;
  }
  
  public function setNextTaskNumber($nextTaskNumber)
  {
    $this->nextTaskNumber = $nextTaskNumber;
  }
  
  public function getNextTaskNumber()
  {
    return $this->nextTaskNumber;
  }
  
  public function setResult($result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(EnterpriseCrmEventbusProtoConditionResult::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoConditionResult');
