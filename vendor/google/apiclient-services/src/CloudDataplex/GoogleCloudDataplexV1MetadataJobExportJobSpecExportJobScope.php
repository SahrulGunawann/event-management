<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1MetadataJobExportJobSpecExportJobScope extends \Google\Collection
{
  protected $collection_key = 'projects';
  
  public $aspectTypes;
  
  public $entryGroups;
  
  public $entryTypes;
  
  public $organizationLevel;
  
  public $projects;

  
  public function setAspectTypes($aspectTypes)
  {
    $this->aspectTypes = $aspectTypes;
  }
  
  public function getAspectTypes()
  {
    return $this->aspectTypes;
  }
  
  public function setEntryGroups($entryGroups)
  {
    $this->entryGroups = $entryGroups;
  }
  
  public function getEntryGroups()
  {
    return $this->entryGroups;
  }
  
  public function setEntryTypes($entryTypes)
  {
    $this->entryTypes = $entryTypes;
  }
  
  public function getEntryTypes()
  {
    return $this->entryTypes;
  }
  
  public function setOrganizationLevel($organizationLevel)
  {
    $this->organizationLevel = $organizationLevel;
  }
  
  public function getOrganizationLevel()
  {
    return $this->organizationLevel;
  }
  
  public function setProjects($projects)
  {
    $this->projects = $projects;
  }
  
  public function getProjects()
  {
    return $this->projects;
  }
}


class_alias(GoogleCloudDataplexV1MetadataJobExportJobSpecExportJobScope::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1MetadataJobExportJobSpecExportJobScope');
