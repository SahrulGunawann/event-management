<?php


namespace Google\Service\NetAppFiles;

class HybridReplicationParameters extends \Google\Collection
{
  
  public const HYBRID_REPLICATION_TYPE_VOLUME_HYBRID_REPLICATION_TYPE_UNSPECIFIED = 'VOLUME_HYBRID_REPLICATION_TYPE_UNSPECIFIED';
  
  public const HYBRID_REPLICATION_TYPE_MIGRATION = 'MIGRATION';
  
  public const HYBRID_REPLICATION_TYPE_CONTINUOUS_REPLICATION = 'CONTINUOUS_REPLICATION';
  
  public const HYBRID_REPLICATION_TYPE_ONPREM_REPLICATION = 'ONPREM_REPLICATION';
  
  public const HYBRID_REPLICATION_TYPE_REVERSE_ONPREM_REPLICATION = 'REVERSE_ONPREM_REPLICATION';
  
  public const REPLICATION_SCHEDULE_HYBRID_REPLICATION_SCHEDULE_UNSPECIFIED = 'HYBRID_REPLICATION_SCHEDULE_UNSPECIFIED';
  
  public const REPLICATION_SCHEDULE_EVERY_10_MINUTES = 'EVERY_10_MINUTES';
  
  public const REPLICATION_SCHEDULE_HOURLY = 'HOURLY';
  
  public const REPLICATION_SCHEDULE_DAILY = 'DAILY';
  protected $collection_key = 'peerIpAddresses';
  
  public $clusterLocation;
  
  public $description;
  
  public $hybridReplicationType;
  
  public $labels;
  
  public $largeVolumeConstituentCount;
  
  public $peerClusterName;
  
  public $peerIpAddresses;
  
  public $peerSvmName;
  
  public $peerVolumeName;
  
  public $replication;
  
  public $replicationSchedule;

  
  public function setClusterLocation($clusterLocation)
  {
    $this->clusterLocation = $clusterLocation;
  }
  
  public function getClusterLocation()
  {
    return $this->clusterLocation;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setHybridReplicationType($hybridReplicationType)
  {
    $this->hybridReplicationType = $hybridReplicationType;
  }
  
  public function getHybridReplicationType()
  {
    return $this->hybridReplicationType;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLargeVolumeConstituentCount($largeVolumeConstituentCount)
  {
    $this->largeVolumeConstituentCount = $largeVolumeConstituentCount;
  }
  
  public function getLargeVolumeConstituentCount()
  {
    return $this->largeVolumeConstituentCount;
  }
  
  public function setPeerClusterName($peerClusterName)
  {
    $this->peerClusterName = $peerClusterName;
  }
  
  public function getPeerClusterName()
  {
    return $this->peerClusterName;
  }
  
  public function setPeerIpAddresses($peerIpAddresses)
  {
    $this->peerIpAddresses = $peerIpAddresses;
  }
  
  public function getPeerIpAddresses()
  {
    return $this->peerIpAddresses;
  }
  
  public function setPeerSvmName($peerSvmName)
  {
    $this->peerSvmName = $peerSvmName;
  }
  
  public function getPeerSvmName()
  {
    return $this->peerSvmName;
  }
  
  public function setPeerVolumeName($peerVolumeName)
  {
    $this->peerVolumeName = $peerVolumeName;
  }
  
  public function getPeerVolumeName()
  {
    return $this->peerVolumeName;
  }
  
  public function setReplication($replication)
  {
    $this->replication = $replication;
  }
  
  public function getReplication()
  {
    return $this->replication;
  }
  
  public function setReplicationSchedule($replicationSchedule)
  {
    $this->replicationSchedule = $replicationSchedule;
  }
  
  public function getReplicationSchedule()
  {
    return $this->replicationSchedule;
  }
}


class_alias(HybridReplicationParameters::class, 'Google_Service_NetAppFiles_HybridReplicationParameters');
