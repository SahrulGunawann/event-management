<?php


namespace Google\Service\SQLAdmin;

class SqlInstancesGetLatestRecoveryTimeResponse extends \Google\Model
{
  
  public $earliestRecoveryTime;
  
  public $kind;
  
  public $latestRecoveryTime;

  
  public function setEarliestRecoveryTime($earliestRecoveryTime)
  {
    $this->earliestRecoveryTime = $earliestRecoveryTime;
  }
  
  public function getEarliestRecoveryTime()
  {
    return $this->earliestRecoveryTime;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLatestRecoveryTime($latestRecoveryTime)
  {
    $this->latestRecoveryTime = $latestRecoveryTime;
  }
  
  public function getLatestRecoveryTime()
  {
    return $this->latestRecoveryTime;
  }
}


class_alias(SqlInstancesGetLatestRecoveryTimeResponse::class, 'Google_Service_SQLAdmin_SqlInstancesGetLatestRecoveryTimeResponse');
