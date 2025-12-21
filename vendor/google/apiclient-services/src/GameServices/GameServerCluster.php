<?php


namespace Google\Service\GameServices;

class GameServerCluster extends \Google\Model
{
  protected $clusterStateType = KubernetesClusterState::class;
  protected $clusterStateDataType = '';
  protected $connectionInfoType = GameServerClusterConnectionInfo::class;
  protected $connectionInfoDataType = '';
  
  public $createTime;
  
  public $description;
  
  public $etag;
  
  public $labels;
  
  public $name;
  
  public $updateTime;

  
  public function setClusterState(KubernetesClusterState $clusterState)
  {
    $this->clusterState = $clusterState;
  }
  
  public function getClusterState()
  {
    return $this->clusterState;
  }
  
  public function setConnectionInfo(GameServerClusterConnectionInfo $connectionInfo)
  {
    $this->connectionInfo = $connectionInfo;
  }
  
  public function getConnectionInfo()
  {
    return $this->connectionInfo;
  }
  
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
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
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
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GameServerCluster::class, 'Google_Service_GameServices_GameServerCluster');
