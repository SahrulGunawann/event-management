<?php


namespace Google\Service\Datastore;

class MutationResult extends \Google\Collection
{
  protected $collection_key = 'transformResults';
  
  public $conflictDetected;
  
  public $createTime;
  protected $keyType = Key::class;
  protected $keyDataType = '';
  protected $transformResultsType = Value::class;
  protected $transformResultsDataType = 'array';
  
  public $updateTime;
  
  public $version;

  
  public function setConflictDetected($conflictDetected)
  {
    $this->conflictDetected = $conflictDetected;
  }
  
  public function getConflictDetected()
  {
    return $this->conflictDetected;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setKey(Key $key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setTransformResults($transformResults)
  {
    $this->transformResults = $transformResults;
  }
  
  public function getTransformResults()
  {
    return $this->transformResults;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(MutationResult::class, 'Google_Service_Datastore_MutationResult');
