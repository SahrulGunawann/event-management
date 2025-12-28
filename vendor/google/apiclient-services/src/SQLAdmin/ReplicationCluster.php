<?php


namespace Google\Service\SQLAdmin;

class ReplicationCluster extends \Google\Model
{
  
  public $drReplica;
  
  public $failoverDrReplicaName;
  
  public $psaWriteEndpoint;

  
  public function setDrReplica($drReplica)
  {
    $this->drReplica = $drReplica;
  }
  
  public function getDrReplica()
  {
    return $this->drReplica;
  }
  
  public function setFailoverDrReplicaName($failoverDrReplicaName)
  {
    $this->failoverDrReplicaName = $failoverDrReplicaName;
  }
  
  public function getFailoverDrReplicaName()
  {
    return $this->failoverDrReplicaName;
  }
  
  public function setPsaWriteEndpoint($psaWriteEndpoint)
  {
    $this->psaWriteEndpoint = $psaWriteEndpoint;
  }
  
  public function getPsaWriteEndpoint()
  {
    return $this->psaWriteEndpoint;
  }
}


class_alias(ReplicationCluster::class, 'Google_Service_SQLAdmin_ReplicationCluster');
