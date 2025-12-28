<?php


namespace Google\Service\NetAppFiles;

class EstablishPeeringRequest extends \Google\Collection
{
  protected $collection_key = 'peerIpAddresses';
  
  public $peerClusterName;
  
  public $peerIpAddresses;
  
  public $peerSvmName;
  
  public $peerVolumeName;

  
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
}


class_alias(EstablishPeeringRequest::class, 'Google_Service_NetAppFiles_EstablishPeeringRequest');
