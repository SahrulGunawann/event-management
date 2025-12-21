<?php


namespace Google\Service\VMwareEngine;

class PrivateCloud extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_DELETED = 'DELETED';
  
  public const STATE_PURGING = 'PURGING';
  
  public const TYPE_STANDARD = 'STANDARD';
  
  public const TYPE_TIME_LIMITED = 'TIME_LIMITED';
  
  public const TYPE_STRETCHED = 'STRETCHED';
  
  public $createTime;
  
  public $deleteTime;
  
  public $description;
  
  public $expireTime;
  protected $hcxType = Hcx::class;
  protected $hcxDataType = '';
  protected $managementClusterType = ManagementCluster::class;
  protected $managementClusterDataType = '';
  
  public $name;
  protected $networkConfigType = NetworkConfig::class;
  protected $networkConfigDataType = '';
  protected $nsxType = Nsx::class;
  protected $nsxDataType = '';
  
  public $state;
  
  public $type;
  
  public $uid;
  
  public $updateTime;
  protected $vcenterType = Vcenter::class;
  protected $vcenterDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setHcx(Hcx $hcx)
  {
    $this->hcx = $hcx;
  }
  
  public function getHcx()
  {
    return $this->hcx;
  }
  
  public function setManagementCluster(ManagementCluster $managementCluster)
  {
    $this->managementCluster = $managementCluster;
  }
  
  public function getManagementCluster()
  {
    return $this->managementCluster;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworkConfig(NetworkConfig $networkConfig)
  {
    $this->networkConfig = $networkConfig;
  }
  
  public function getNetworkConfig()
  {
    return $this->networkConfig;
  }
  
  public function setNsx(Nsx $nsx)
  {
    $this->nsx = $nsx;
  }
  
  public function getNsx()
  {
    return $this->nsx;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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
  
  public function setVcenter(Vcenter $vcenter)
  {
    $this->vcenter = $vcenter;
  }
  
  public function getVcenter()
  {
    return $this->vcenter;
  }
}


class_alias(PrivateCloud::class, 'Google_Service_VMwareEngine_PrivateCloud');
