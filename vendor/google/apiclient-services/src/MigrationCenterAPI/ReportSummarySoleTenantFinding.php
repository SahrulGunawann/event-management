<?php


namespace Google\Service\MigrationCenterAPI;

class ReportSummarySoleTenantFinding extends \Google\Collection
{
  protected $collection_key = 'nodeAllocations';
  
  public $allocatedAssetCount;
  
  public $allocatedRegions;
  protected $nodeAllocationsType = ReportSummarySoleTenantNodeAllocation::class;
  protected $nodeAllocationsDataType = 'array';

  
  public function setAllocatedAssetCount($allocatedAssetCount)
  {
    $this->allocatedAssetCount = $allocatedAssetCount;
  }
  
  public function getAllocatedAssetCount()
  {
    return $this->allocatedAssetCount;
  }
  
  public function setAllocatedRegions($allocatedRegions)
  {
    $this->allocatedRegions = $allocatedRegions;
  }
  
  public function getAllocatedRegions()
  {
    return $this->allocatedRegions;
  }
  
  public function setNodeAllocations($nodeAllocations)
  {
    $this->nodeAllocations = $nodeAllocations;
  }
  
  public function getNodeAllocations()
  {
    return $this->nodeAllocations;
  }
}


class_alias(ReportSummarySoleTenantFinding::class, 'Google_Service_MigrationCenterAPI_ReportSummarySoleTenantFinding');
