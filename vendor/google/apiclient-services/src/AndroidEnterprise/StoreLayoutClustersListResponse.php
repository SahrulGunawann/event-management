<?php


namespace Google\Service\AndroidEnterprise;

class StoreLayoutClustersListResponse extends \Google\Collection
{
  protected $collection_key = 'cluster';
  protected $clusterType = StoreCluster::class;
  protected $clusterDataType = 'array';

  
  public function setCluster($cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
  }
}


class_alias(StoreLayoutClustersListResponse::class, 'Google_Service_AndroidEnterprise_StoreLayoutClustersListResponse');
