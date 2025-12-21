<?php


namespace Google\Service\OSConfig;

class GoogleCloudOsconfigV2OrchestrationScopeLocationSelector extends \Google\Collection
{
  protected $collection_key = 'includedLocations';
  
  public $includedLocations;

  
  public function setIncludedLocations($includedLocations)
  {
    $this->includedLocations = $includedLocations;
  }
  
  public function getIncludedLocations()
  {
    return $this->includedLocations;
  }
}


class_alias(GoogleCloudOsconfigV2OrchestrationScopeLocationSelector::class, 'Google_Service_OSConfig_GoogleCloudOsconfigV2OrchestrationScopeLocationSelector');
