<?php


namespace Google\Service\MigrationCenterAPI;

class ReportSummaryVmwareNodeAllocation extends \Google\Model
{
  
  public $allocatedAssetCount;
  
  public $nodeCount;
  protected $vmwareNodeType = ReportSummaryVmwareNode::class;
  protected $vmwareNodeDataType = '';

  
  public function setAllocatedAssetCount($allocatedAssetCount)
  {
    $this->allocatedAssetCount = $allocatedAssetCount;
  }
  
  public function getAllocatedAssetCount()
  {
    return $this->allocatedAssetCount;
  }
  
  public function setNodeCount($nodeCount)
  {
    $this->nodeCount = $nodeCount;
  }
  
  public function getNodeCount()
  {
    return $this->nodeCount;
  }
  
  public function setVmwareNode(ReportSummaryVmwareNode $vmwareNode)
  {
    $this->vmwareNode = $vmwareNode;
  }
  
  public function getVmwareNode()
  {
    return $this->vmwareNode;
  }
}


class_alias(ReportSummaryVmwareNodeAllocation::class, 'Google_Service_MigrationCenterAPI_ReportSummaryVmwareNodeAllocation');
