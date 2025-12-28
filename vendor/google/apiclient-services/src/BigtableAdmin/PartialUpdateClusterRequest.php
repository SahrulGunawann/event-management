<?php


namespace Google\Service\BigtableAdmin;

class PartialUpdateClusterRequest extends \Google\Model
{
  protected $clusterType = Cluster::class;
  protected $clusterDataType = '';
  
  public $updateMask;

  
  public function setCluster(Cluster $cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(PartialUpdateClusterRequest::class, 'Google_Service_BigtableAdmin_PartialUpdateClusterRequest');
