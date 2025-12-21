<?php


namespace Google\Service\CloudDeploy;

class RepairPhase extends \Google\Model
{
  protected $retryType = RetryPhase::class;
  protected $retryDataType = '';
  protected $rollbackType = RollbackAttempt::class;
  protected $rollbackDataType = '';

  
  public function setRetry(RetryPhase $retry)
  {
    $this->retry = $retry;
  }
  
  public function getRetry()
  {
    return $this->retry;
  }
  
  public function setRollback(RollbackAttempt $rollback)
  {
    $this->rollback = $rollback;
  }
  
  public function getRollback()
  {
    return $this->rollback;
  }
}


class_alias(RepairPhase::class, 'Google_Service_CloudDeploy_RepairPhase');
