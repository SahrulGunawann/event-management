<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1SearchCatalogRequestScope extends \Google\Collection
{
  protected $collection_key = 'restrictedLocations';
  
  public $includeGcpPublicDatasets;
  
  public $includeOrgIds;
  
  public $includeProjectIds;
  
  public $includePublicTagTemplates;
  
  public $restrictedLocations;
  
  public $starredOnly;

  
  public function setIncludeGcpPublicDatasets($includeGcpPublicDatasets)
  {
    $this->includeGcpPublicDatasets = $includeGcpPublicDatasets;
  }
  
  public function getIncludeGcpPublicDatasets()
  {
    return $this->includeGcpPublicDatasets;
  }
  
  public function setIncludeOrgIds($includeOrgIds)
  {
    $this->includeOrgIds = $includeOrgIds;
  }
  
  public function getIncludeOrgIds()
  {
    return $this->includeOrgIds;
  }
  
  public function setIncludeProjectIds($includeProjectIds)
  {
    $this->includeProjectIds = $includeProjectIds;
  }
  
  public function getIncludeProjectIds()
  {
    return $this->includeProjectIds;
  }
  
  public function setIncludePublicTagTemplates($includePublicTagTemplates)
  {
    $this->includePublicTagTemplates = $includePublicTagTemplates;
  }
  
  public function getIncludePublicTagTemplates()
  {
    return $this->includePublicTagTemplates;
  }
  
  public function setRestrictedLocations($restrictedLocations)
  {
    $this->restrictedLocations = $restrictedLocations;
  }
  
  public function getRestrictedLocations()
  {
    return $this->restrictedLocations;
  }
  
  public function setStarredOnly($starredOnly)
  {
    $this->starredOnly = $starredOnly;
  }
  
  public function getStarredOnly()
  {
    return $this->starredOnly;
  }
}


class_alias(GoogleCloudDatacatalogV1SearchCatalogRequestScope::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1SearchCatalogRequestScope');
