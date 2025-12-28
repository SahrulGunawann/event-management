<?php


namespace Google\Service\APIManagement;

class ApiOperation extends \Google\Model
{
  
  public $count;
  
  public $firstSeenTime;
  protected $httpOperationType = HttpOperation::class;
  protected $httpOperationDataType = '';
  
  public $lastSeenTime;
  
  public $name;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setFirstSeenTime($firstSeenTime)
  {
    $this->firstSeenTime = $firstSeenTime;
  }
  
  public function getFirstSeenTime()
  {
    return $this->firstSeenTime;
  }
  
  public function setHttpOperation(HttpOperation $httpOperation)
  {
    $this->httpOperation = $httpOperation;
  }
  
  public function getHttpOperation()
  {
    return $this->httpOperation;
  }
  
  public function setLastSeenTime($lastSeenTime)
  {
    $this->lastSeenTime = $lastSeenTime;
  }
  
  public function getLastSeenTime()
  {
    return $this->lastSeenTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(ApiOperation::class, 'Google_Service_APIManagement_ApiOperation');
