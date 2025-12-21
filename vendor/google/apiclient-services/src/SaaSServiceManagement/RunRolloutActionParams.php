<?php


namespace Google\Service\SaaSServiceManagement;

class RunRolloutActionParams extends \Google\Model
{
  
  public $retryFailedOperations;

  
  public function setRetryFailedOperations($retryFailedOperations)
  {
    $this->retryFailedOperations = $retryFailedOperations;
  }
  
  public function getRetryFailedOperations()
  {
    return $this->retryFailedOperations;
  }
}


class_alias(RunRolloutActionParams::class, 'Google_Service_SaaSServiceManagement_RunRolloutActionParams');
