<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1MetadataJobImportJobSpecImportJobScope extends \Google\Collection
{
  protected $collection_key = 'referencedEntryScopes';
  
  public $aspectTypes;
  
  public $entryGroups;
  
  public $entryLinkTypes;
  
  public $entryTypes;
  
  public $glossaries;
  
  public $referencedEntryScopes;

  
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
  
  public function setEntryLinkTypes($entryLinkTypes)
  {
    $this->entryLinkTypes = $entryLinkTypes;
  }
  
  public function getEntryLinkTypes()
  {
    return $this->entryLinkTypes;
  }
  
  public function setEntryTypes($entryTypes)
  {
    $this->entryTypes = $entryTypes;
  }
  
  public function getEntryTypes()
  {
    return $this->entryTypes;
  }
  
  public function setGlossaries($glossaries)
  {
    $this->glossaries = $glossaries;
  }
  
  public function getGlossaries()
  {
    return $this->glossaries;
  }
  
  public function setReferencedEntryScopes($referencedEntryScopes)
  {
    $this->referencedEntryScopes = $referencedEntryScopes;
  }
  
  public function getReferencedEntryScopes()
  {
    return $this->referencedEntryScopes;
  }
}


class_alias(GoogleCloudDataplexV1MetadataJobImportJobSpecImportJobScope::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1MetadataJobImportJobSpecImportJobScope');
