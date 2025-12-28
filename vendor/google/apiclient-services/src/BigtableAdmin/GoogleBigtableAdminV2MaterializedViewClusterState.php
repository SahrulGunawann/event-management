<?php


namespace Google\Service\BigtableAdmin;

class GoogleBigtableAdminV2MaterializedViewClusterState extends \Google\Model
{
  
  public const REPLICATION_STATE_STATE_NOT_KNOWN = 'STATE_NOT_KNOWN';
  
  public const REPLICATION_STATE_INITIALIZING = 'INITIALIZING';
  
  public const REPLICATION_STATE_READY = 'READY';
  
  public $replicationState;

  
  public function setReplicationState($replicationState)
  {
    $this->replicationState = $replicationState;
  }
  
  public function getReplicationState()
  {
    return $this->replicationState;
  }
}


class_alias(GoogleBigtableAdminV2MaterializedViewClusterState::class, 'Google_Service_BigtableAdmin_GoogleBigtableAdminV2MaterializedViewClusterState');
