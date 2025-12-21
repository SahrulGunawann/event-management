<?php


namespace Google\Service\OSConfig;

class OSPolicyAssignmentInstanceFilter extends \Google\Collection
{
  protected $collection_key = 'inventories';
  
  public $all;
  protected $exclusionLabelsType = OSPolicyAssignmentLabelSet::class;
  protected $exclusionLabelsDataType = 'array';
  protected $inclusionLabelsType = OSPolicyAssignmentLabelSet::class;
  protected $inclusionLabelsDataType = 'array';
  protected $inventoriesType = OSPolicyAssignmentInstanceFilterInventory::class;
  protected $inventoriesDataType = 'array';

  
  public function setAll($all)
  {
    $this->all = $all;
  }
  
  public function getAll()
  {
    return $this->all;
  }
  
  public function setExclusionLabels($exclusionLabels)
  {
    $this->exclusionLabels = $exclusionLabels;
  }
  
  public function getExclusionLabels()
  {
    return $this->exclusionLabels;
  }
  
  public function setInclusionLabels($inclusionLabels)
  {
    $this->inclusionLabels = $inclusionLabels;
  }
  
  public function getInclusionLabels()
  {
    return $this->inclusionLabels;
  }
  
  public function setInventories($inventories)
  {
    $this->inventories = $inventories;
  }
  
  public function getInventories()
  {
    return $this->inventories;
  }
}


class_alias(OSPolicyAssignmentInstanceFilter::class, 'Google_Service_OSConfig_OSPolicyAssignmentInstanceFilter');
