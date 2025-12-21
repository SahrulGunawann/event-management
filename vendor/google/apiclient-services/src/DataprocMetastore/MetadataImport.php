<?php


namespace Google\Service\DataprocMetastore;

class MetadataImport extends \Google\Model
{
  
  public $createTime;
  protected $databaseDumpType = DatabaseDump::class;
  protected $databaseDumpDataType = '';
  
  public $description;
  
  public $endTime;
  
  public $name;
  
  public $state;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDatabaseDump(DatabaseDump $databaseDump)
  {
    $this->databaseDump = $databaseDump;
  }
  
  public function getDatabaseDump()
  {
    return $this->databaseDump;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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


class_alias(MetadataImport::class, 'Google_Service_DataprocMetastore_MetadataImport');
