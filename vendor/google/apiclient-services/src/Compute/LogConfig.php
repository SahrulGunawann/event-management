<?php


namespace Google\Service\Compute;

class LogConfig extends \Google\Model
{
  protected $cloudAuditType = LogConfigCloudAuditOptions::class;
  protected $cloudAuditDataType = '';
  protected $counterType = LogConfigCounterOptions::class;
  protected $counterDataType = '';
  protected $dataAccessType = LogConfigDataAccessOptions::class;
  protected $dataAccessDataType = '';

  
  public function setCloudAudit(LogConfigCloudAuditOptions $cloudAudit)
  {
    $this->cloudAudit = $cloudAudit;
  }
  
  public function getCloudAudit()
  {
    return $this->cloudAudit;
  }
  
  public function setCounter(LogConfigCounterOptions $counter)
  {
    $this->counter = $counter;
  }
  
  public function getCounter()
  {
    return $this->counter;
  }
  
  public function setDataAccess(LogConfigDataAccessOptions $dataAccess)
  {
    $this->dataAccess = $dataAccess;
  }
  
  public function getDataAccess()
  {
    return $this->dataAccess;
  }
}


class_alias(LogConfig::class, 'Google_Service_Compute_LogConfig');
