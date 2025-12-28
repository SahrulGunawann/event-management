<?php


namespace Google\Service\OSConfig;

class GoogleCloudOsconfigV2OrchestrationScope extends \Google\Collection
{
  protected $collection_key = 'selectors';
  protected $selectorsType = GoogleCloudOsconfigV2OrchestrationScopeSelector::class;
  protected $selectorsDataType = 'array';

  
  public function setSelectors($selectors)
  {
    $this->selectors = $selectors;
  }
  
  public function getSelectors()
  {
    return $this->selectors;
  }
}


class_alias(GoogleCloudOsconfigV2OrchestrationScope::class, 'Google_Service_OSConfig_GoogleCloudOsconfigV2OrchestrationScope');
