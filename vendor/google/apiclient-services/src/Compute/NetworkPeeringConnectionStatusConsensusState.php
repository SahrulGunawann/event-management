<?php


namespace Google\Service\Compute;

class NetworkPeeringConnectionStatusConsensusState extends \Google\Model
{
  
  public const DELETE_STATUS_DELETE_ACKNOWLEDGED = 'DELETE_ACKNOWLEDGED';
  public const DELETE_STATUS_DELETE_STATUS_UNSPECIFIED = 'DELETE_STATUS_UNSPECIFIED';
  
  public const DELETE_STATUS_LOCAL_DELETE_REQUESTED = 'LOCAL_DELETE_REQUESTED';
  
  public const DELETE_STATUS_PEER_DELETE_REQUESTED = 'PEER_DELETE_REQUESTED';
  
  public const UPDATE_STATUS_IN_SYNC = 'IN_SYNC';
  
  public const UPDATE_STATUS_PENDING_LOCAL_ACKNOWLEDMENT = 'PENDING_LOCAL_ACKNOWLEDMENT';
  
  public const UPDATE_STATUS_PENDING_PEER_ACKNOWLEDGEMENT = 'PENDING_PEER_ACKNOWLEDGEMENT';
  public const UPDATE_STATUS_UPDATE_STATUS_UNSPECIFIED = 'UPDATE_STATUS_UNSPECIFIED';
  
  public $deleteStatus;
  
  public $updateStatus;

  
  public function setDeleteStatus($deleteStatus)
  {
    $this->deleteStatus = $deleteStatus;
  }
  
  public function getDeleteStatus()
  {
    return $this->deleteStatus;
  }
  
  public function setUpdateStatus($updateStatus)
  {
    $this->updateStatus = $updateStatus;
  }
  
  public function getUpdateStatus()
  {
    return $this->updateStatus;
  }
}


class_alias(NetworkPeeringConnectionStatusConsensusState::class, 'Google_Service_Compute_NetworkPeeringConnectionStatusConsensusState');
