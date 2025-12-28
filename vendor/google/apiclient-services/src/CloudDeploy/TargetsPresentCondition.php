<?php


namespace Google\Service\CloudDeploy;

class TargetsPresentCondition extends \Google\Collection
{
  protected $collection_key = 'missingTargets';
  
  public $missingTargets;
  
  public $status;
  
  public $updateTime;

  
  public function setMissingTargets($missingTargets)
  {
    $this->missingTargets = $missingTargets;
  }
  
  public function getMissingTargets()
  {
    return $this->missingTargets;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(TargetsPresentCondition::class, 'Google_Service_CloudDeploy_TargetsPresentCondition');
