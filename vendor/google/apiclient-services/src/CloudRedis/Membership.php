<?php


namespace Google\Service\CloudRedis;

class Membership extends \Google\Collection
{
  protected $collection_key = 'secondaryClusters';
  protected $primaryClusterType = RemoteCluster::class;
  protected $primaryClusterDataType = '';
  protected $secondaryClustersType = RemoteCluster::class;
  protected $secondaryClustersDataType = 'array';

  
  public function setPrimaryCluster(RemoteCluster $primaryCluster)
  {
    $this->primaryCluster = $primaryCluster;
  }
  
  public function getPrimaryCluster()
  {
    return $this->primaryCluster;
  }
  
  public function setSecondaryClusters($secondaryClusters)
  {
    $this->secondaryClusters = $secondaryClusters;
  }
  
  public function getSecondaryClusters()
  {
    return $this->secondaryClusters;
  }
}


class_alias(Membership::class, 'Google_Service_CloudRedis_Membership');
