<?php


namespace Google\Service\WorkloadManager;

class SqlserverWorkload extends \Google\Collection
{
  protected $collection_key = 'databases';
  protected $agsType = AvailabilityGroup::class;
  protected $agsDataType = 'array';
  protected $clusterType = Cluster::class;
  protected $clusterDataType = '';
  protected $databasesType = Database::class;
  protected $databasesDataType = 'array';
  protected $loadBalancerServerType = LoadBalancerServer::class;
  protected $loadBalancerServerDataType = '';

  
  public function setAgs($ags)
  {
    $this->ags = $ags;
  }
  
  public function getAgs()
  {
    return $this->ags;
  }
  
  public function setCluster(Cluster $cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
  }
  
  public function setDatabases($databases)
  {
    $this->databases = $databases;
  }
  
  public function getDatabases()
  {
    return $this->databases;
  }
  
  public function setLoadBalancerServer(LoadBalancerServer $loadBalancerServer)
  {
    $this->loadBalancerServer = $loadBalancerServer;
  }
  
  public function getLoadBalancerServer()
  {
    return $this->loadBalancerServer;
  }
}


class_alias(SqlserverWorkload::class, 'Google_Service_WorkloadManager_SqlserverWorkload');
