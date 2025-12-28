<?php


namespace Google\Service\Spanner;

class DirectedReadOptions extends \Google\Model
{
  protected $excludeReplicasType = ExcludeReplicas::class;
  protected $excludeReplicasDataType = '';
  protected $includeReplicasType = IncludeReplicas::class;
  protected $includeReplicasDataType = '';

  
  public function setExcludeReplicas(ExcludeReplicas $excludeReplicas)
  {
    $this->excludeReplicas = $excludeReplicas;
  }
  
  public function getExcludeReplicas()
  {
    return $this->excludeReplicas;
  }
  
  public function setIncludeReplicas(IncludeReplicas $includeReplicas)
  {
    $this->includeReplicas = $includeReplicas;
  }
  
  public function getIncludeReplicas()
  {
    return $this->includeReplicas;
  }
}


class_alias(DirectedReadOptions::class, 'Google_Service_Spanner_DirectedReadOptions');
