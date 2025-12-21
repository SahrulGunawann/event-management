<?php


namespace Google\Service\Datastream;

class MongodbSourceConfig extends \Google\Model
{
  
  public const JSON_MODE_MONGODB_JSON_MODE_UNSPECIFIED = 'MONGODB_JSON_MODE_UNSPECIFIED';
  
  public const JSON_MODE_STRICT = 'STRICT';
  
  public const JSON_MODE_CANONICAL = 'CANONICAL';
  protected $excludeObjectsType = MongodbCluster::class;
  protected $excludeObjectsDataType = '';
  protected $includeObjectsType = MongodbCluster::class;
  protected $includeObjectsDataType = '';
  
  public $jsonMode;
  
  public $maxConcurrentBackfillTasks;

  
  public function setExcludeObjects(MongodbCluster $excludeObjects)
  {
    $this->excludeObjects = $excludeObjects;
  }
  
  public function getExcludeObjects()
  {
    return $this->excludeObjects;
  }
  
  public function setIncludeObjects(MongodbCluster $includeObjects)
  {
    $this->includeObjects = $includeObjects;
  }
  
  public function getIncludeObjects()
  {
    return $this->includeObjects;
  }
  
  public function setJsonMode($jsonMode)
  {
    $this->jsonMode = $jsonMode;
  }
  
  public function getJsonMode()
  {
    return $this->jsonMode;
  }
  
  public function setMaxConcurrentBackfillTasks($maxConcurrentBackfillTasks)
  {
    $this->maxConcurrentBackfillTasks = $maxConcurrentBackfillTasks;
  }
  
  public function getMaxConcurrentBackfillTasks()
  {
    return $this->maxConcurrentBackfillTasks;
  }
}


class_alias(MongodbSourceConfig::class, 'Google_Service_Datastream_MongodbSourceConfig');
