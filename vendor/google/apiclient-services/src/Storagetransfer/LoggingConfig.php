<?php


namespace Google\Service\Storagetransfer;

class LoggingConfig extends \Google\Collection
{
  protected $collection_key = 'logActions';
  
  public $enableOnpremGcsTransferLogs;
  
  public $logActionStates;
  
  public $logActions;

  
  public function setEnableOnpremGcsTransferLogs($enableOnpremGcsTransferLogs)
  {
    $this->enableOnpremGcsTransferLogs = $enableOnpremGcsTransferLogs;
  }
  
  public function getEnableOnpremGcsTransferLogs()
  {
    return $this->enableOnpremGcsTransferLogs;
  }
  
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


class_alias(LoggingConfig::class, 'Google_Service_Storagetransfer_LoggingConfig');
