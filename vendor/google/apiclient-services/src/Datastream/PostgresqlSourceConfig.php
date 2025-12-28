<?php


namespace Google\Service\Datastream;

class PostgresqlSourceConfig extends \Google\Model
{
  protected $excludeObjectsType = PostgresqlRdbms::class;
  protected $excludeObjectsDataType = '';
  protected $includeObjectsType = PostgresqlRdbms::class;
  protected $includeObjectsDataType = '';
  
  public $maxConcurrentBackfillTasks;
  
  public $publication;
  
  public $replicationSlot;

  
  public function setExcludeObjects(PostgresqlRdbms $excludeObjects)
  {
    $this->excludeObjects = $excludeObjects;
  }
  
  public function getExcludeObjects()
  {
    return $this->excludeObjects;
  }
  
  public function setIncludeObjects(PostgresqlRdbms $includeObjects)
  {
    $this->includeObjects = $includeObjects;
  }
  
  public function getIncludeObjects()
  {
    return $this->includeObjects;
  }
  
  public function setMaxConcurrentBackfillTasks($maxConcurrentBackfillTasks)
  {
    $this->maxConcurrentBackfillTasks = $maxConcurrentBackfillTasks;
  }
  
  public function getMaxConcurrentBackfillTasks()
  {
    return $this->maxConcurrentBackfillTasks;
  }
  
  public function setPublication($publication)
  {
    $this->publication = $publication;
  }
  
  public function getPublication()
  {
    return $this->publication;
  }
  
  public function setReplicationSlot($replicationSlot)
  {
    $this->replicationSlot = $replicationSlot;
  }
  
  public function getReplicationSlot()
  {
    return $this->replicationSlot;
  }
}


class_alias(PostgresqlSourceConfig::class, 'Google_Service_Datastream_PostgresqlSourceConfig');
