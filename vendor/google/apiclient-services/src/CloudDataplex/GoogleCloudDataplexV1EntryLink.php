<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1EntryLink extends \Google\Collection
{
  protected $collection_key = 'entryReferences';
  
  public $createTime;
  
  public $entryLinkType;
  protected $entryReferencesType = GoogleCloudDataplexV1EntryLinkEntryReference::class;
  protected $entryReferencesDataType = 'array';
  
  public $name;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEntryLinkType($entryLinkType)
  {
    $this->entryLinkType = $entryLinkType;
  }
  
  public function getEntryLinkType()
  {
    return $this->entryLinkType;
  }
  
  public function setEntryReferences($entryReferences)
  {
    $this->entryReferences = $entryReferences;
  }
  
  public function getEntryReferences()
  {
    return $this->entryReferences;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudDataplexV1EntryLink::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1EntryLink');
