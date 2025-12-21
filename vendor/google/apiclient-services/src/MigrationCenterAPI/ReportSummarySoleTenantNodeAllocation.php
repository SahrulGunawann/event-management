<?php


namespace Google\Service\MigrationCenterAPI;

class ReportSummarySoleTenantNodeAllocation extends \Google\Model
{
  
  public $allocatedAssetCount;
  protected $nodeType = SoleTenantNodeType::class;
  protected $nodeDataType = '';
  
  public $nodeCount;

  
  public function setAllocatedAssetCount($allocatedAssetCount)
  {
    $this->allocatedAssetCount = $allocatedAssetCount;
  }
  
  public function getAllocatedAssetCount()
  {
    return $this->allocatedAssetCount;
  }
  
  public function setNode(SoleTenantNodeType $node)
  {
    $this->node = $node;
  }
  
  public function getNode()
  {
    return $this->node;
  }
  
  public function setNodeCount($nodeCount)
  {
    $this->nodeCount = $nodeCount;
  }
  
  public function getNodeCount()
  {
    return $this->nodeCount;
  }
}


class_alias(ReportSummarySoleTenantNodeAllocation::class, 'Google_Service_MigrationCenterAPI_ReportSummarySoleTenantNodeAllocation');
