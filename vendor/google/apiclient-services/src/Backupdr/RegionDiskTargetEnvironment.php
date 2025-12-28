<?php


namespace Google\Service\Backupdr;

class RegionDiskTargetEnvironment extends \Google\Collection
{
  protected $collection_key = 'replicaZones';
  
  public $project;
  
  public $region;
  
  public $replicaZones;

  
  public function setProject($project)
  {
    $this->project = $project;
  }
  
  public function getProject()
  {
    return $this->project;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setReplicaZones($replicaZones)
  {
    $this->replicaZones = $replicaZones;
  }
  
  public function getReplicaZones()
  {
    return $this->replicaZones;
  }
}


class_alias(RegionDiskTargetEnvironment::class, 'Google_Service_Backupdr_RegionDiskTargetEnvironment');
