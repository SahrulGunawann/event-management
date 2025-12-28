<?php


namespace Google\Service\CloudFilestore;

class PromoteReplicaRequest extends \Google\Model
{
  
  public $peerInstance;

  
  public function setPeerInstance($peerInstance)
  {
    $this->peerInstance = $peerInstance;
  }
  
  public function getPeerInstance()
  {
    return $this->peerInstance;
  }
}


class_alias(PromoteReplicaRequest::class, 'Google_Service_CloudFilestore_PromoteReplicaRequest');
