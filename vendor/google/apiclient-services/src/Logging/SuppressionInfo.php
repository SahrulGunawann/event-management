<?php


namespace Google\Service\Logging;

class SuppressionInfo extends \Google\Model
{
  
  public const REASON_REASON_UNSPECIFIED = 'REASON_UNSPECIFIED';
  
  public const REASON_RATE_LIMIT = 'RATE_LIMIT';
  
  public const REASON_NOT_CONSUMED = 'NOT_CONSUMED';
  
  public $reason;
  
  public $suppressedCount;

  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
  
  public function setSuppressedCount($suppressedCount)
  {
    $this->suppressedCount = $suppressedCount;
  }
  
  public function getSuppressedCount()
  {
    return $this->suppressedCount;
  }
}


class_alias(SuppressionInfo::class, 'Google_Service_Logging_SuppressionInfo');
