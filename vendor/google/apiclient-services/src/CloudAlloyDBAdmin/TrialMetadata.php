<?php


namespace Google\Service\CloudAlloyDBAdmin;

class TrialMetadata extends \Google\Model
{
  
  public $endTime;
  
  public $graceEndTime;
  
  public $startTime;
  
  public $upgradeTime;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setGraceEndTime($graceEndTime)
  {
    $this->graceEndTime = $graceEndTime;
  }
  
  public function getGraceEndTime()
  {
    return $this->graceEndTime;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setUpgradeTime($upgradeTime)
  {
    $this->upgradeTime = $upgradeTime;
  }
  
  public function getUpgradeTime()
  {
    return $this->upgradeTime;
  }
}


class_alias(TrialMetadata::class, 'Google_Service_CloudAlloyDBAdmin_TrialMetadata');
