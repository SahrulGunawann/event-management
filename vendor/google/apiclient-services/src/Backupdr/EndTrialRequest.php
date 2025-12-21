<?php


namespace Google\Service\Backupdr;

class EndTrialRequest extends \Google\Model
{
  
  public const END_REASON_END_REASON_UNSPECIFIED = 'END_REASON_UNSPECIFIED';
  
  public const END_REASON_MOVE_TO_PAID = 'MOVE_TO_PAID';
  
  public const END_REASON_DISCONTINUED = 'DISCONTINUED';
  
  public $endReason;

  
  public function setEndReason($endReason)
  {
    $this->endReason = $endReason;
  }
  
  public function getEndReason()
  {
    return $this->endReason;
  }
}


class_alias(EndTrialRequest::class, 'Google_Service_Backupdr_EndTrialRequest');
