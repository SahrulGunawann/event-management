<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1MetadataJobImportJobResult extends \Google\Model
{
  
  public $createdEntries;
  
  public $createdEntryLinks;
  
  public $deletedEntries;
  
  public $deletedEntryLinks;
  
  public $recreatedEntries;
  
  public $unchangedEntries;
  
  public $unchangedEntryLinks;
  
  public $updateTime;
  
  public $updatedEntries;

  
  public function setCreatedEntries($createdEntries)
  {
    $this->createdEntries = $createdEntries;
  }
  
  public function getCreatedEntries()
  {
    return $this->createdEntries;
  }
  
  public function setCreatedEntryLinks($createdEntryLinks)
  {
    $this->createdEntryLinks = $createdEntryLinks;
  }
  
  public function getCreatedEntryLinks()
  {
    return $this->createdEntryLinks;
  }
  
  public function setDeletedEntries($deletedEntries)
  {
    $this->deletedEntries = $deletedEntries;
  }
  
  public function getDeletedEntries()
  {
    return $this->deletedEntries;
  }
  
  public function setDeletedEntryLinks($deletedEntryLinks)
  {
    $this->deletedEntryLinks = $deletedEntryLinks;
  }
  
  public function getDeletedEntryLinks()
  {
    return $this->deletedEntryLinks;
  }
  
  public function setRecreatedEntries($recreatedEntries)
  {
    $this->recreatedEntries = $recreatedEntries;
  }
  
  public function getRecreatedEntries()
  {
    return $this->recreatedEntries;
  }
  
  public function setUnchangedEntries($unchangedEntries)
  {
    $this->unchangedEntries = $unchangedEntries;
  }
  
  public function getUnchangedEntries()
  {
    return $this->unchangedEntries;
  }
  
  public function setUnchangedEntryLinks($unchangedEntryLinks)
  {
    $this->unchangedEntryLinks = $unchangedEntryLinks;
  }
  
  public function getUnchangedEntryLinks()
  {
    return $this->unchangedEntryLinks;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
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


class_alias(GoogleCloudDataplexV1MetadataJobImportJobResult::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1MetadataJobImportJobResult');
