<?php


namespace Google\Service\CloudDeploy;

class Rollback extends \Google\Model
{
  
  public $destinationPhase;
  
  public $disableRollbackIfRolloutPending;

  
  public function setDestinationPhase($destinationPhase)
  {
    $this->destinationPhase = $destinationPhase;
  }
  
  public function getDestinationPhase()
  {
    return $this->destinationPhase;
  }
  
  public function setDisableRollbackIfRolloutPending($disableRollbackIfRolloutPending)
  {
    $this->disableRollbackIfRolloutPending = $disableRollbackIfRolloutPending;
  }
  
  public function getDisableRollbackIfRolloutPending()
  {
    return $this->disableRollbackIfRolloutPending;
  }
}


class_alias(Rollback::class, 'Google_Service_CloudDeploy_Rollback');
