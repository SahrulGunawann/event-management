<?php


namespace Google\Service\Container;

class UserManagedKeysConfig extends \Google\Collection
{
  protected $collection_key = 'serviceAccountVerificationKeys';
  
  public $aggregationCa;
  
  public $clusterCa;
  
  public $controlPlaneDiskEncryptionKey;
  
  public $controlPlaneDiskEncryptionKeyVersions;
  
  public $etcdApiCa;
  
  public $etcdPeerCa;
  
  public $gkeopsEtcdBackupEncryptionKey;
  
  public $serviceAccountSigningKeys;
  
  public $serviceAccountVerificationKeys;

  
  public function setAggregationCa($aggregationCa)
  {
    $this->aggregationCa = $aggregationCa;
  }
  
  public function getAggregationCa()
  {
    return $this->aggregationCa;
  }
  
  public function setClusterCa($clusterCa)
  {
    $this->clusterCa = $clusterCa;
  }
  
  public function getClusterCa()
  {
    return $this->clusterCa;
  }
  
  public function setControlPlaneDiskEncryptionKey($controlPlaneDiskEncryptionKey)
  {
    $this->controlPlaneDiskEncryptionKey = $controlPlaneDiskEncryptionKey;
  }
  
  public function getControlPlaneDiskEncryptionKey()
  {
    return $this->controlPlaneDiskEncryptionKey;
  }
  
  public function setControlPlaneDiskEncryptionKeyVersions($controlPlaneDiskEncryptionKeyVersions)
  {
    $this->controlPlaneDiskEncryptionKeyVersions = $controlPlaneDiskEncryptionKeyVersions;
  }
  
  public function getControlPlaneDiskEncryptionKeyVersions()
  {
    return $this->controlPlaneDiskEncryptionKeyVersions;
  }
  
  public function setEtcdApiCa($etcdApiCa)
  {
    $this->etcdApiCa = $etcdApiCa;
  }
  
  public function getEtcdApiCa()
  {
    return $this->etcdApiCa;
  }
  
  public function setEtcdPeerCa($etcdPeerCa)
  {
    $this->etcdPeerCa = $etcdPeerCa;
  }
  
  public function getEtcdPeerCa()
  {
    return $this->etcdPeerCa;
  }
  
  public function setGkeopsEtcdBackupEncryptionKey($gkeopsEtcdBackupEncryptionKey)
  {
    $this->gkeopsEtcdBackupEncryptionKey = $gkeopsEtcdBackupEncryptionKey;
  }
  
  public function getGkeopsEtcdBackupEncryptionKey()
  {
    return $this->gkeopsEtcdBackupEncryptionKey;
  }
  
  public function setServiceAccountSigningKeys($serviceAccountSigningKeys)
  {
    $this->serviceAccountSigningKeys = $serviceAccountSigningKeys;
  }
  
  public function getServiceAccountSigningKeys()
  {
    return $this->serviceAccountSigningKeys;
  }
  
  public function setServiceAccountVerificationKeys($serviceAccountVerificationKeys)
  {
    $this->serviceAccountVerificationKeys = $serviceAccountVerificationKeys;
  }
  
  public function getServiceAccountVerificationKeys()
  {
    return $this->serviceAccountVerificationKeys;
  }
}


class_alias(UserManagedKeysConfig::class, 'Google_Service_Container_UserManagedKeysConfig');
