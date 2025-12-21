<?php


namespace Google\Service\GKEOnPrem;

class VmwareAdminVCenterConfig extends \Google\Model
{
  
  public $address;
  
  public $caCertData;
  
  public $cluster;
  
  public $dataDisk;
  
  public $datacenter;
  
  public $datastore;
  
  public $folder;
  
  public $resourcePool;
  
  public $storagePolicyName;

  
  public function setAddress($address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setCaCertData($caCertData)
  {
    $this->caCertData = $caCertData;
  }
  
  public function getCaCertData()
  {
    return $this->caCertData;
  }
  
  public function setCluster($cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
  }
  
  public function setDataDisk($dataDisk)
  {
    $this->dataDisk = $dataDisk;
  }
  
  public function getDataDisk()
  {
    return $this->dataDisk;
  }
  
  public function setDatacenter($datacenter)
  {
    $this->datacenter = $datacenter;
  }
  
  public function getDatacenter()
  {
    return $this->datacenter;
  }
  
  public function setDatastore($datastore)
  {
    $this->datastore = $datastore;
  }
  
  public function getDatastore()
  {
    return $this->datastore;
  }
  
  public function setFolder($folder)
  {
    $this->folder = $folder;
  }
  
  public function getFolder()
  {
    return $this->folder;
  }
  
  public function setResourcePool($resourcePool)
  {
    $this->resourcePool = $resourcePool;
  }
  
  public function getResourcePool()
  {
    return $this->resourcePool;
  }
  
  public function setStoragePolicyName($storagePolicyName)
  {
    $this->storagePolicyName = $storagePolicyName;
  }
  
  public function getStoragePolicyName()
  {
    return $this->storagePolicyName;
  }
}


class_alias(VmwareAdminVCenterConfig::class, 'Google_Service_GKEOnPrem_VmwareAdminVCenterConfig');
