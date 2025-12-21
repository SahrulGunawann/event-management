<?php


namespace Google\Service\GameServices;

class LogConfig extends \Google\Model
{
  protected $cloudAuditType = CloudAuditOptions::class;
  protected $cloudAuditDataType = '';
  protected $counterType = CounterOptions::class;
  protected $counterDataType = '';
  protected $dataAccessType = DataAccessOptions::class;
  protected $dataAccessDataType = '';

  
  public function setCloudAudit(CloudAuditOptions $cloudAudit)
  {
    $this->cloudAudit = $cloudAudit;
  }
  
  public function getCloudAudit()
  {
    return $this->cloudAudit;
  }
  
  public function setCounter(CounterOptions $counter)
  {
    $this->counter = $counter;
  }
  
  public function getCounter()
  {
    return $this->counter;
  }
  
  public function setDataAccess(DataAccessOptions $dataAccess)
  {
    $this->dataAccess = $dataAccess;
  }
  
  public function getDataAccess()
  {
    return $this->dataAccess;
  }
}


class_alias(LogConfig::class, 'Google_Service_GameServices_LogConfig');
