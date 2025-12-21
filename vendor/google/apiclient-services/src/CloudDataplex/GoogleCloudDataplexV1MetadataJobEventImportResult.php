<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1MetadataJobEventImportResult extends \Google\Model
{
  
  public $createdEntries;
  
  public $deletedEntries;
  
  public $mutatedEntryGroups;
  
  public $recreatedEntries;
  
  public $state;
  
  public $unchangedEntries;
  
  public $updatedEntries;

  
  public function setCreatedEntries($createdEntries)
  {
    $this->createdEntries = $createdEntries;
  }
  
  public function getCreatedEntries()
  {
    return $this->createdEntries;
  }
  
  public function setDeletedEntries($deletedEntries)
  {
    $this->deletedEntries = $deletedEntries;
  }
  
  public function getDeletedEntries()
  {
    return $this->deletedEntries;
  }
  
  public function setMutatedEntryGroups($mutatedEntryGroups)
  {
    $this->mutatedEntryGroups = $mutatedEntryGroups;
  }
  
  public function getMutatedEntryGroups()
  {
    return $this->mutatedEntryGroups;
  }
  
  public function setRecreatedEntries($recreatedEntries)
  {
    $this->recreatedEntries = $recreatedEntries;
  }
  
  public function getRecreatedEntries()
  {
    return $this->recreatedEntries;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUnchangedEntries($unchangedEntries)
  {
    $this->unchangedEntries = $unchangedEntries;
  }
  
  public function getUnchangedEntries()
  {
    return $this->unchangedEntries;
  }
  
  public function setUpdatedEntries($updatedEntries)
  {
    $this->updatedEntries = $updatedEntries;
  }
  
  public function getUpdatedEntries()
  {
    return $this->updatedEntries;
  }
}


class_alias(GoogleCloudDataplexV1MetadataJobEventImportResult::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1MetadataJobEventImportResult');
