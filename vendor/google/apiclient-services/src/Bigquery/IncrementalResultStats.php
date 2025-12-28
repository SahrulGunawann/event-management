<?php


namespace Google\Service\Bigquery;

class IncrementalResultStats extends \Google\Model
{
  
  public const DISABLED_REASON_DISABLED_REASON_UNSPECIFIED = 'DISABLED_REASON_UNSPECIFIED';
  
  public const DISABLED_REASON_OTHER = 'OTHER';
  
  public $disabledReason;
  
  public $resultSetLastModifyTime;
  
  public $resultSetLastReplaceTime;

  
  public function setDisabledReason($disabledReason)
  {
    $this->disabledReason = $disabledReason;
  }
  
  public function getDisabledReason()
  {
    return $this->disabledReason;
  }
  
  public function setResultSetLastModifyTime($resultSetLastModifyTime)
  {
    $this->resultSetLastModifyTime = $resultSetLastModifyTime;
  }
  
  public function getResultSetLastModifyTime()
  {
    return $this->resultSetLastModifyTime;
  }
  
  public function setResultSetLastReplaceTime($resultSetLastReplaceTime)
  {
    $this->resultSetLastReplaceTime = $resultSetLastReplaceTime;
  }
  
  public function getResultSetLastReplaceTime()
  {
    return $this->resultSetLastReplaceTime;
  }
}


class_alias(IncrementalResultStats::class, 'Google_Service_Bigquery_IncrementalResultStats');
