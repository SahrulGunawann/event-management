<?php


namespace Google\Service\VMMigrationService;

class ComputeScheduling extends \Google\Collection
{
  
  public const ON_HOST_MAINTENANCE_ON_HOST_MAINTENANCE_UNSPECIFIED = 'ON_HOST_MAINTENANCE_UNSPECIFIED';
  
  public const ON_HOST_MAINTENANCE_TERMINATE = 'TERMINATE';
  
  public const ON_HOST_MAINTENANCE_MIGRATE = 'MIGRATE';
  
  public const RESTART_TYPE_RESTART_TYPE_UNSPECIFIED = 'RESTART_TYPE_UNSPECIFIED';
  
  public const RESTART_TYPE_AUTOMATIC_RESTART = 'AUTOMATIC_RESTART';
  
  public const RESTART_TYPE_NO_AUTOMATIC_RESTART = 'NO_AUTOMATIC_RESTART';
  protected $collection_key = 'nodeAffinities';
  
  public $minNodeCpus;
  protected $nodeAffinitiesType = SchedulingNodeAffinity::class;
  protected $nodeAffinitiesDataType = 'array';
  
  public $onHostMaintenance;
  
  public $restartType;

  
  public function setMinNodeCpus($minNodeCpus)
  {
    $this->minNodeCpus = $minNodeCpus;
  }
  
  public function getMinNodeCpus()
  {
    return $this->minNodeCpus;
  }
  
  public function setNodeAffinities($nodeAffinities)
  {
    $this->nodeAffinities = $nodeAffinities;
  }
  
  public function getNodeAffinities()
  {
    return $this->nodeAffinities;
  }
  
  public function setOnHostMaintenance($onHostMaintenance)
  {
    $this->onHostMaintenance = $onHostMaintenance;
  }
  
  public function getOnHostMaintenance()
  {
    return $this->onHostMaintenance;
  }
  
  public function setRestartType($restartType)
  {
    $this->restartType = $restartType;
  }
  
  public function getRestartType()
  {
    return $this->restartType;
  }
}


class_alias(ComputeScheduling::class, 'Google_Service_VMMigrationService_ComputeScheduling');
