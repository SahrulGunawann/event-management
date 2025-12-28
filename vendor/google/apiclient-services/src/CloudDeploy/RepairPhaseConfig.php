<?php


namespace Google\Service\CloudDeploy;

class RepairPhaseConfig extends \Google\Model
{
  protected $retryType = Retry::class;
  protected $retryDataType = '';
  protected $rollbackType = Rollback::class;
  protected $rollbackDataType = '';

  
  public function setRetry(Retry $retry)
  {
    $this->retry = $retry;
  }
  
  public function getRetry()
  {
    return $this->retry;
  }
  
  public function setRollback(Rollback $rollback)
  {
    $this->rollback = $rollback;
  }
  
  public function getRollback()
  {
    return $this->rollback;
  }
}


class_alias(RepairPhaseConfig::class, 'Google_Service_CloudDeploy_RepairPhaseConfig');
