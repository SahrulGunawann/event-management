<?php


namespace Google\Service\Batch;

class ActionCondition extends \Google\Collection
{
  protected $collection_key = 'exitCodes';
  
  public $exitCodes;

  
  public function setExitCodes($exitCodes)
  {
    $this->exitCodes = $exitCodes;
  }
  
  public function getExitCodes()
  {
    return $this->exitCodes;
  }
}


class_alias(ActionCondition::class, 'Google_Service_Batch_ActionCondition');
