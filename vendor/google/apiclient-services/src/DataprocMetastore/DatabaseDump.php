<?php


namespace Google\Service\DataprocMetastore;

class DatabaseDump extends \Google\Model
{
  
  public $databaseType;
  
  public $gcsUri;
  
  public $sourceDatabase;
  
  public $type;

  
  public function setDatabaseType($databaseType)
  {
    $this->databaseType = $databaseType;
  }
  
  public function getDatabaseType()
  {
    return $this->databaseType;
  }
  
  public function setGcsUri($gcsUri)
  {
    $this->gcsUri = $gcsUri;
  }
  
  public function getGcsUri()
  {
    return $this->gcsUri;
  }
  
  public function setSourceDatabase($sourceDatabase)
  {
    $this->sourceDatabase = $sourceDatabase;
  }
  
  public function getSourceDatabase()
  {
    return $this->sourceDatabase;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(DatabaseDump::class, 'Google_Service_DataprocMetastore_DatabaseDump');
