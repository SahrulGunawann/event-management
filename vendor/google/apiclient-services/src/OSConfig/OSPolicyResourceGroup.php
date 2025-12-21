<?php


namespace Google\Service\OSConfig;

class OSPolicyResourceGroup extends \Google\Collection
{
  protected $collection_key = 'resources';
  protected $inventoryFiltersType = OSPolicyInventoryFilter::class;
  protected $inventoryFiltersDataType = 'array';
  protected $resourcesType = OSPolicyResource::class;
  protected $resourcesDataType = 'array';

  
  public function setInventoryFilters($inventoryFilters)
  {
    $this->inventoryFilters = $inventoryFilters;
  }
  
  public function getInventoryFilters()
  {
    return $this->inventoryFilters;
  }
  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
}


class_alias(OSPolicyResourceGroup::class, 'Google_Service_OSConfig_OSPolicyResourceGroup');
