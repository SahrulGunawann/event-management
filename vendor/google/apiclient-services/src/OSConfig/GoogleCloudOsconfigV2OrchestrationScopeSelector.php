<?php


namespace Google\Service\OSConfig;

class GoogleCloudOsconfigV2OrchestrationScopeSelector extends \Google\Model
{
  protected $locationSelectorType = GoogleCloudOsconfigV2OrchestrationScopeLocationSelector::class;
  protected $locationSelectorDataType = '';
  protected $resourceHierarchySelectorType = GoogleCloudOsconfigV2OrchestrationScopeResourceHierarchySelector::class;
  protected $resourceHierarchySelectorDataType = '';

  
  public function setLocationSelector(GoogleCloudOsconfigV2OrchestrationScopeLocationSelector $locationSelector)
  {
    $this->locationSelector = $locationSelector;
  }
  
  public function getLocationSelector()
  {
    return $this->locationSelector;
  }
  
  public function setResourceHierarchySelector(GoogleCloudOsconfigV2OrchestrationScopeResourceHierarchySelector $resourceHierarchySelector)
  {
    $this->resourceHierarchySelector = $resourceHierarchySelector;
  }
  
  public function getResourceHierarchySelector()
  {
    return $this->resourceHierarchySelector;
  }
}


class_alias(GoogleCloudOsconfigV2OrchestrationScopeSelector::class, 'Google_Service_OSConfig_GoogleCloudOsconfigV2OrchestrationScopeSelector');
