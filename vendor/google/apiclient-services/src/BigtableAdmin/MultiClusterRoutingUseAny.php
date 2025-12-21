<?php


namespace Google\Service\BigtableAdmin;

class MultiClusterRoutingUseAny extends \Google\Collection
{
  protected $collection_key = 'clusterIds';
  
  public $clusterIds;
  protected $rowAffinityType = RowAffinity::class;
  protected $rowAffinityDataType = '';

  
  public function setClusterIds($clusterIds)
  {
    $this->clusterIds = $clusterIds;
  }
  
  public function getClusterIds()
  {
    return $this->clusterIds;
  }
  
  public function setRowAffinity(RowAffinity $rowAffinity)
  {
    $this->rowAffinity = $rowAffinity;
  }
  
  public function getRowAffinity()
  {
    return $this->rowAffinity;
  }
}


class_alias(MultiClusterRoutingUseAny::class, 'Google_Service_BigtableAdmin_MultiClusterRoutingUseAny');
