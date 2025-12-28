<?php


namespace Google\Service\StorageBatchOperations;

class LoggingConfig extends \Google\Collection
{
  protected $collection_key = 'logActions';
  
  public $logActionStates;
  
  public $logActions;

  
  public function setLogActionStates($logActionStates)
  {
    $this->logActionStates = $logActionStates;
  }
  
  public function getLogActionStates()
  {
    return $this->logActionStates;
  }
  
  public function setLogActions($logActions)
  {
    $this->logActions = $logActions;
  }
  
  public function getLogActions()
  {
    return $this->logActions;
  }
}


class_alias(LoggingConfig::class, 'Google_Service_StorageBatchOperations_LoggingConfig');
