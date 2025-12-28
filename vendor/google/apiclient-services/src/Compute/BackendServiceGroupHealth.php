<?php


namespace Google\Service\Compute;

class BackendServiceGroupHealth extends \Google\Collection
{
  protected $collection_key = 'healthStatus';
  
  public $annotations;
  protected $healthStatusType = HealthStatus::class;
  protected $healthStatusDataType = 'array';
  
  public $kind;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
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


class_alias(BackendServiceGroupHealth::class, 'Google_Service_Compute_BackendServiceGroupHealth');
