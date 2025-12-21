<?php


namespace Google\Service\VMwareEngine;

class NetworkPeering extends \Google\Model
{
  
  public const PEER_NETWORK_TYPE_PEER_NETWORK_TYPE_UNSPECIFIED = 'PEER_NETWORK_TYPE_UNSPECIFIED';
  
  public const PEER_NETWORK_TYPE_STANDARD = 'STANDARD';
  
  public const PEER_NETWORK_TYPE_VMWARE_ENGINE_NETWORK = 'VMWARE_ENGINE_NETWORK';
  
  public const PEER_NETWORK_TYPE_PRIVATE_SERVICES_ACCESS = 'PRIVATE_SERVICES_ACCESS';
  
  public const PEER_NETWORK_TYPE_NETAPP_CLOUD_VOLUMES = 'NETAPP_CLOUD_VOLUMES';
  
  public const PEER_NETWORK_TYPE_THIRD_PARTY_SERVICE = 'THIRD_PARTY_SERVICE';
  
  public const PEER_NETWORK_TYPE_DELL_POWERSCALE = 'DELL_POWERSCALE';
  
  public const PEER_NETWORK_TYPE_GOOGLE_CLOUD_NETAPP_VOLUMES = 'GOOGLE_CLOUD_NETAPP_VOLUMES';
  
  public const PEER_NETWORK_TYPE_GOOGLE_CLOUD_FILESTORE_INSTANCES = 'GOOGLE_CLOUD_FILESTORE_INSTANCES';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_INACTIVE = 'INACTIVE';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public $createTime;
  
  public $description;
  
  public $exchangeSubnetRoutes;
  
  public $exportCustomRoutes;
  
  public $exportCustomRoutesWithPublicIp;
  
  public $importCustomRoutes;
  
  public $importCustomRoutesWithPublicIp;
  
  public $name;
  
  public $peerMtu;
  
  public $peerNetwork;
  
  public $peerNetworkType;
  
  public $state;
  
  public $stateDetails;
  
  public $uid;
  
  public $updateTime;
  
  public $vmwareEngineNetwork;

  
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
  
  public function setExchangeSubnetRoutes($exchangeSubnetRoutes)
  {
    $this->exchangeSubnetRoutes = $exchangeSubnetRoutes;
  }
  
  public function getExchangeSubnetRoutes()
  {
    return $this->exchangeSubnetRoutes;
  }
  
  public function setExportCustomRoutes($exportCustomRoutes)
  {
    $this->exportCustomRoutes = $exportCustomRoutes;
  }
  
  public function getExportCustomRoutes()
  {
    return $this->exportCustomRoutes;
  }
  
  public function setExportCustomRoutesWithPublicIp($exportCustomRoutesWithPublicIp)
  {
    $this->exportCustomRoutesWithPublicIp = $exportCustomRoutesWithPublicIp;
  }
  
  public function getExportCustomRoutesWithPublicIp()
  {
    return $this->exportCustomRoutesWithPublicIp;
  }
  
  public function setImportCustomRoutes($importCustomRoutes)
  {
    $this->importCustomRoutes = $importCustomRoutes;
  }
  
  public function getImportCustomRoutes()
  {
    return $this->importCustomRoutes;
  }
  
  public function setImportCustomRoutesWithPublicIp($importCustomRoutesWithPublicIp)
  {
    $this->importCustomRoutesWithPublicIp = $importCustomRoutesWithPublicIp;
  }
  
  public function getImportCustomRoutesWithPublicIp()
  {
    return $this->importCustomRoutesWithPublicIp;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPeerMtu($peerMtu)
  {
    $this->peerMtu = $peerMtu;
  }
  
  public function getPeerMtu()
  {
    return $this->peerMtu;
  }
  
  public function setPeerNetwork($peerNetwork)
  {
    $this->peerNetwork = $peerNetwork;
  }
  
  public function getPeerNetwork()
  {
    return $this->peerNetwork;
  }
  
  public function setPeerNetworkType($peerNetworkType)
  {
    $this->peerNetworkType = $peerNetworkType;
  }
  
  public function getPeerNetworkType()
  {
    return $this->peerNetworkType;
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
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVmwareEngineNetwork($vmwareEngineNetwork)
  {
    $this->vmwareEngineNetwork = $vmwareEngineNetwork;
  }
  
  public function getVmwareEngineNetwork()
  {
    return $this->vmwareEngineNetwork;
  }
}


class_alias(NetworkPeering::class, 'Google_Service_VMwareEngine_NetworkPeering');
