<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1Entry extends \Google\Model
{
  protected $aspectsType = GoogleCloudDataplexV1Aspect::class;
  protected $aspectsDataType = 'map';
  
  public $createTime;
  protected $entrySourceType = GoogleCloudDataplexV1EntrySource::class;
  protected $entrySourceDataType = '';
  
  public $entryType;
  
  public $fullyQualifiedName;
  
  public $name;
  
  public $parentEntry;
  
  public $updateTime;

  
  public function setAspects($aspects)
  {
    $this->aspects = $aspects;
  }
  
  public function getAspects()
  {
    return $this->aspects;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEntrySource(GoogleCloudDataplexV1EntrySource $entrySource)
  {
    $this->entrySource = $entrySource;
  }
  
  public function getEntrySource()
  {
    return $this->entrySource;
  }
  
  public function setEntryType($entryType)
  {
    $this->entryType = $entryType;
  }
  
  public function getEntryType()
  {
    return $this->entryType;
  }
  
  public function setFullyQualifiedName($fullyQualifiedName)
  {
    $this->fullyQualifiedName = $fullyQualifiedName;
  }
  
  public function getFullyQualifiedName()
  {
    return $this->fullyQualifiedName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParentEntry($parentEntry)
  {
    $this->parentEntry = $parentEntry;
  }
  
  public function getParentEntry()
  {
    return $this->parentEntry;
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


class_alias(GoogleCloudDataplexV1Entry::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1Entry');
