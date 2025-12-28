<?php


namespace Google\Service\NetAppFiles;

class CacheParameters extends \Google\Collection
{
  
  public const CACHE_STATE_CACHE_STATE_UNSPECIFIED = 'CACHE_STATE_UNSPECIFIED';
  
  public const CACHE_STATE_PENDING_CLUSTER_PEERING = 'PENDING_CLUSTER_PEERING';
  
  public const CACHE_STATE_PENDING_SVM_PEERING = 'PENDING_SVM_PEERING';
  
  public const CACHE_STATE_PEERED = 'PEERED';
  
  public const CACHE_STATE_ERROR = 'ERROR';
  protected $collection_key = 'peerIpAddresses';
  protected $cacheConfigType = CacheConfig::class;
  protected $cacheConfigDataType = '';
  
  public $cacheState;
  
  public $command;
  
  public $enableGlobalFileLock;
  
  public $passphrase;
  
  public $peerClusterName;
  
  public $peerIpAddresses;
  
  public $peerSvmName;
  
  public $peerVolumeName;
  
  public $peeringCommandExpiryTime;
  
  public $stateDetails;

  
  public function setCacheConfig(CacheConfig $cacheConfig)
  {
    $this->cacheConfig = $cacheConfig;
  }
  
  public function getCacheConfig()
  {
    return $this->cacheConfig;
  }
  
  public function setCacheState($cacheState)
  {
    $this->cacheState = $cacheState;
  }
  
  public function getCacheState()
  {
    return $this->cacheState;
  }
  
  public function setCommand($command)
  {
    $this->command = $command;
  }
  
  public function getCommand()
  {
    return $this->command;
  }
  
  public function setEnableGlobalFileLock($enableGlobalFileLock)
  {
    $this->enableGlobalFileLock = $enableGlobalFileLock;
  }
  
  public function getEnableGlobalFileLock()
  {
    return $this->enableGlobalFileLock;
  }
  
  public function setPassphrase($passphrase)
  {
    $this->passphrase = $passphrase;
  }
  
  public function getPassphrase()
  {
    return $this->passphrase;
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
  
  public function setPeeringCommandExpiryTime($peeringCommandExpiryTime)
  {
    $this->peeringCommandExpiryTime = $peeringCommandExpiryTime;
  }
  
  public function getPeeringCommandExpiryTime()
  {
    return $this->peeringCommandExpiryTime;
  }
  
  public function setStateDetails($stateDetails)
  {
    $this->stateDetails = $stateDetails;
  }
  
  public function getStateDetails()
  {
    return $this->stateDetails;
  }
}


class_alias(CacheParameters::class, 'Google_Service_NetAppFiles_CacheParameters');
