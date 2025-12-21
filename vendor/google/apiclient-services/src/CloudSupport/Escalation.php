<?php


namespace Google\Service\CloudSupport;

class Escalation extends \Google\Model
{
  
  public const REASON_REASON_UNSPECIFIED = 'REASON_UNSPECIFIED';
  
  public const REASON_RESOLUTION_TIME = 'RESOLUTION_TIME';
  
  public const REASON_TECHNICAL_EXPERTISE = 'TECHNICAL_EXPERTISE';
  
  public const REASON_BUSINESS_IMPACT = 'BUSINESS_IMPACT';
  
  public $justification;
  
  public $reason;

  
  public function setJustification($justification)
  {
    $this->justification = $justification;
  }
  
  public function getJustification()
  {
    return $this->justification;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(Escalation::class, 'Google_Service_CloudSupport_Escalation');
