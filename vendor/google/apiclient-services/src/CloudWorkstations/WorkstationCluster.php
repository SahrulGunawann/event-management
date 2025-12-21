<?php


namespace Google\Service\CloudWorkstations;

class WorkstationCluster extends \Google\Collection
{
  protected $collection_key = 'conditions';
  
  public $annotations;
  protected $conditionsType = Status::class;
  protected $conditionsDataType = 'array';
  
  public $controlPlaneIp;
  
  public $createTime;
  
  public $degraded;
  
  public $deleteTime;
  
  public $displayName;
  protected $domainConfigType = DomainConfig::class;
  protected $domainConfigDataType = '';
  
  public $etag;
  protected $gatewayConfigType = GatewayConfig::class;
  protected $gatewayConfigDataType = '';
  
  public $labels;
  
  public $name;
  
  public $network;
  protected $privateClusterConfigType = PrivateClusterConfig::class;
  protected $privateClusterConfigDataType = '';
  
  public $reconciling;
  
  public $subnetwork;
  
  public $tags;
  
  public $uid;
  
  public $updateTime;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
  
  public function setControlPlaneIp($controlPlaneIp)
  {
    $this->controlPlaneIp = $controlPlaneIp;
  }
  
  public function getControlPlaneIp()
  {
    return $this->controlPlaneIp;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDegraded($degraded)
  {
    $this->degraded = $degraded;
  }
  
  public function getDegraded()
  {
    return $this->degraded;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDomainConfig(DomainConfig $domainConfig)
  {
    $this->domainConfig = $domainConfig;
  }
  
  public function getDomainConfig()
  {
    return $this->domainConfig;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setGatewayConfig(GatewayConfig $gatewayConfig)
  {
    $this->gatewayConfig = $gatewayConfig;
  }
  
  public function getGatewayConfig()
  {
    return $this->gatewayConfig;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setPrivateClusterConfig(PrivateClusterConfig $privateClusterConfig)
  {
    $this->privateClusterConfig = $privateClusterConfig;
  }
  
  public function getPrivateClusterConfig()
  {
    return $this->privateClusterConfig;
  }
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
  }
  
  public function setSubnetwork($subnetwork)
  {
    $this->subnetwork = $subnetwork;
  }
  
  public function getSubnetwork()
  {
    return $this->subnetwork;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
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
}


class_alias(WorkstationCluster::class, 'Google_Service_CloudWorkstations_WorkstationCluster');
