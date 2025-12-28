<?php


namespace Google\Service\Compute;

class TargetPoolInstanceHealth extends \Google\Collection
{
  protected $collection_key = 'healthStatus';
  protected $healthStatusType = HealthStatus::class;
  protected $healthStatusDataType = 'array';
  
  public $kind;

  
  public function setHealthStatus($healthStatus)
  {
    $this->healthStatus = $healthStatus;
  }
  
  public function getHealthStatus()
  {
    return $this->healthStatus;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(TargetPoolInstanceHealth::class, 'Google_Service_Compute_TargetPoolInstanceHealth');
