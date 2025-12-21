<?php


namespace Google\Service\Backupdr;

class TriggerBackupRequest extends \Google\Model
{
  
  public $customRetentionDays;
  
  public $labels;
  
  public $requestId;
  
  public $ruleId;

  
  public function setCustomRetentionDays($customRetentionDays)
  {
    $this->customRetentionDays = $customRetentionDays;
  }
  
  public function getCustomRetentionDays()
  {
    return $this->customRetentionDays;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setRuleId($ruleId)
  {
    $this->ruleId = $ruleId;
  }
  
  public function getRuleId()
  {
    return $this->ruleId;
  }
}


class_alias(TriggerBackupRequest::class, 'Google_Service_Backupdr_TriggerBackupRequest');
