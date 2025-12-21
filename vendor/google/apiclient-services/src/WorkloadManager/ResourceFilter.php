<?php


namespace Google\Service\WorkloadManager;

class ResourceFilter extends \Google\Collection
{
  protected $collection_key = 'scopes';
  protected $gceInstanceFilterType = GceInstanceFilter::class;
  protected $gceInstanceFilterDataType = '';
  
  public $inclusionLabels;
  
  public $resourceIdPatterns;
  
  public $scopes;

  
  public function setGceInstanceFilter(GceInstanceFilter $gceInstanceFilter)
  {
    $this->gceInstanceFilter = $gceInstanceFilter;
  }
  
  public function getGceInstanceFilter()
  {
    return $this->gceInstanceFilter;
  }
  
  public function setInclusionLabels($inclusionLabels)
  {
    $this->inclusionLabels = $inclusionLabels;
  }
  
  public function getInclusionLabels()
  {
    return $this->inclusionLabels;
  }
  
  public function setResourceIdPatterns($resourceIdPatterns)
  {
    $this->resourceIdPatterns = $resourceIdPatterns;
  }
  
  public function getResourceIdPatterns()
  {
    return $this->resourceIdPatterns;
  }
  
  public function setScopes($scopes)
  {
    $this->scopes = $scopes;
  }
  
  public function getScopes()
  {
    return $this->scopes;
  }
}


class_alias(ResourceFilter::class, 'Google_Service_WorkloadManager_ResourceFilter');
