<?php


namespace Google\Service\CloudRedis;

class RemoteCluster extends \Google\Model
{
  
  public $cluster;
  
  public $uid;

  
  public function setCluster($cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
}


class_alias(RemoteCluster::class, 'Google_Service_CloudRedis_RemoteCluster');
