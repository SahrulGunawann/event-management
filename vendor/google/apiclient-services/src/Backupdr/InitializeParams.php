<?php


namespace Google\Service\Backupdr;

class InitializeParams extends \Google\Collection
{
  protected $collection_key = 'replicaZones';
  
  public $diskName;
  
  public $replicaZones;

  
  public function setDiskName($diskName)
  {
    $this->diskName = $diskName;
  }
  
  public function getDiskName()
  {
    return $this->diskName;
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


class_alias(InitializeParams::class, 'Google_Service_Backupdr_InitializeParams');
