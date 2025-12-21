<?php


namespace Google\Service\Firestore;

class WriteResult extends \Google\Collection
{
  protected $collection_key = 'transformResults';
  protected $transformResultsType = Value::class;
  protected $transformResultsDataType = 'array';
  
  public $updateTime;

  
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
}


class_alias(WriteResult::class, 'Google_Service_Firestore_WriteResult');
