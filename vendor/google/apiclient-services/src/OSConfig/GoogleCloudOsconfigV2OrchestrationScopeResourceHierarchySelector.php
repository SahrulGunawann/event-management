<?php


namespace Google\Service\OSConfig;

class GoogleCloudOsconfigV2OrchestrationScopeResourceHierarchySelector extends \Google\Collection
{
  protected $collection_key = 'includedProjects';
  
  public $includedFolders;
  
  public $includedProjects;

  
  public function setIncludedFolders($includedFolders)
  {
    $this->includedFolders = $includedFolders;
  }
  
  public function getIncludedFolders()
  {
    return $this->includedFolders;
  }
  
  public function setIncludedProjects($includedProjects)
  {
    $this->includedProjects = $includedProjects;
  }
  
  public function getIncludedProjects()
  {
    return $this->includedProjects;
  }
}


class_alias(GoogleCloudOsconfigV2OrchestrationScopeResourceHierarchySelector::class, 'Google_Service_OSConfig_GoogleCloudOsconfigV2OrchestrationScopeResourceHierarchySelector');
