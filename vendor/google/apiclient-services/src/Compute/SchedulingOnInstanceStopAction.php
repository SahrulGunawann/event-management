<?php


namespace Google\Service\Compute;

class SchedulingOnInstanceStopAction extends \Google\Model
{
  
  public $discardLocalSsd;

  
  public function setDiscardLocalSsd($discardLocalSsd)
  {
    $this->discardLocalSsd = $discardLocalSsd;
  }
  
  public function getDiscardLocalSsd()
  {
    return $this->discardLocalSsd;
  }
}


class_alias(SchedulingOnInstanceStopAction::class, 'Google_Service_Compute_SchedulingOnInstanceStopAction');
