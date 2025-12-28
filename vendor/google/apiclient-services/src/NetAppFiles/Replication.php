<?php


namespace Google\Service\NetAppFiles;

class Replication extends \Google\Model
{
  
  public const HYBRID_REPLICATION_TYPE_HYBRID_REPLICATION_TYPE_UNSPECIFIED = 'HYBRID_REPLICATION_TYPE_UNSPECIFIED';
  
  public const HYBRID_REPLICATION_TYPE_MIGRATION = 'MIGRATION';
  
  public const HYBRID_REPLICATION_TYPE_CONTINUOUS_REPLICATION = 'CONTINUOUS_REPLICATION';
  
  public const HYBRID_REPLICATION_TYPE_ONPREM_REPLICATION = 'ONPREM_REPLICATION';
  
  public const HYBRID_REPLICATION_TYPE_REVERSE_ONPREM_REPLICATION = 'REVERSE_ONPREM_REPLICATION';
  
  public const MIRROR_STATE_MIRROR_STATE_UNSPECIFIED = 'MIRROR_STATE_UNSPECIFIED';
  
  public const MIRROR_STATE_PREPARING = 'PREPARING';
  
  public const MIRROR_STATE_MIRRORED = 'MIRRORED';
  
  public const MIRROR_STATE_STOPPED = 'STOPPED';
  
  public const MIRROR_STATE_TRANSFERRING = 'TRANSFERRING';
  
  public const MIRROR_STATE_BASELINE_TRANSFERRING = 'BASELINE_TRANSFERRING';
  
  public const MIRROR_STATE_ABORTED = 'ABORTED';
  
  public const MIRROR_STATE_EXTERNALLY_MANAGED = 'EXTERNALLY_MANAGED';
  
  public const MIRROR_STATE_PENDING_PEERING = 'PENDING_PEERING';
  
  public const REPLICATION_SCHEDULE_REPLICATION_SCHEDULE_UNSPECIFIED = 'REPLICATION_SCHEDULE_UNSPECIFIED';
  
  public const REPLICATION_SCHEDULE_EVERY_10_MINUTES = 'EVERY_10_MINUTES';
  
  public const REPLICATION_SCHEDULE_HOURLY = 'HOURLY';
  
  public const REPLICATION_SCHEDULE_DAILY = 'DAILY';
  
  public const ROLE_REPLICATION_ROLE_UNSPECIFIED = 'REPLICATION_ROLE_UNSPECIFIED';
  
  public const ROLE_SOURCE = 'SOURCE';
  
  public const ROLE_DESTINATION = 'DESTINATION';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_PENDING_CLUSTER_PEERING = 'PENDING_CLUSTER_PEERING';
  
  public const STATE_PENDING_SVM_PEERING = 'PENDING_SVM_PEERING';
  
  public const STATE_PENDING_REMOTE_RESYNC = 'PENDING_REMOTE_RESYNC';
  
  public const STATE_EXTERNALLY_MANAGED_REPLICATION = 'EXTERNALLY_MANAGED_REPLICATION';
  
  public $clusterLocation;
  
  public $createTime;
  
  public $description;
  
  public $destinationVolume;
  protected $destinationVolumeParametersType = DestinationVolumeParameters::class;
  protected $destinationVolumeParametersDataType = '';
  
  public $healthy;
  protected $hybridPeeringDetailsType = HybridPeeringDetails::class;
  protected $hybridPeeringDetailsDataType = '';
  
  public $hybridReplicationType;
  protected $hybridReplicationUserCommandsType = UserCommands::class;
  protected $hybridReplicationUserCommandsDataType = '';
  
  public $labels;
  
  public $mirrorState;
  
  public $name;
  
  public $replicationSchedule;
  
  public $role;
  
  public $sourceVolume;
  
  public $state;
  
  public $stateDetails;
  protected $transferStatsType = TransferStats::class;
  protected $transferStatsDataType = '';

  
  public function setClusterLocation($clusterLocation)
  {
    $this->clusterLocation = $clusterLocation;
  }
  
  public function getClusterLocation()
  {
    return $this->clusterLocation;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDestinationVolume($destinationVolume)
  {
    $this->destinationVolume = $destinationVolume;
  }
  
  public function getDestinationVolume()
  {
    return $this->destinationVolume;
  }
  
  public function setDestinationVolumeParameters(DestinationVolumeParameters $destinationVolumeParameters)
  {
    $this->destinationVolumeParameters = $destinationVolumeParameters;
  }
  
  public function getDestinationVolumeParameters()
  {
    return $this->destinationVolumeParameters;
  }
  
  public function setHealthy($healthy)
  {
    $this->healthy = $healthy;
  }
  
  public function getHealthy()
  {
    return $this->healthy;
  }
  
  public function setHybridPeeringDetails(HybridPeeringDetails $hybridPeeringDetails)
  {
    $this->hybridPeeringDetails = $hybridPeeringDetails;
  }
  
  public function getHybridPeeringDetails()
  {
    return $this->hybridPeeringDetails;
  }
  
  public function setHybridReplicationType($hybridReplicationType)
  {
    $this->hybridReplicationType = $hybridReplicationType;
  }
  
  public function getHybridReplicationType()
  {
    return $this->hybridReplicationType;
  }
  
  public function setHybridReplicationUserCommands(UserCommands $hybridReplicationUserCommands)
  {
    $this->hybridReplicationUserCommands = $hybridReplicationUserCommands;
  }
  
  public function getHybridReplicationUserCommands()
  {
    return $this->hybridReplicationUserCommands;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMirrorState($mirrorState)
  {
    $this->mirrorState = $mirrorState;
  }
  
  public function getMirrorState()
  {
    return $this->mirrorState;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReplicationSchedule($replicationSchedule)
  {
    $this->replicationSchedule = $replicationSchedule;
  }
  
  public function getReplicationSchedule()
  {
    return $this->replicationSchedule;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
  
  public function setSourceVolume($sourceVolume)
  {
    $this->sourceVolume = $sourceVolume;
  }
  
  public function getSourceVolume()
  {
    return $this->sourceVolume;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateDetails($stateDetails)
  {
    $this->stateDetails = $stateDetails;
  }
  
  public function getStateDetails()
  {
    return $this->stateDetails;
  }
  
  public function setTransferStats(TransferStats $transferStats)
  {
    $this->transferStats = $transferStats;
  }
  
  public function getTransferStats()
  {
    return $this->transferStats;
  }
}


class_alias(Replication::class, 'Google_Service_NetAppFiles_Replication');
