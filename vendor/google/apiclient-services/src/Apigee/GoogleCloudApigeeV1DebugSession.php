<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1DebugSession extends \Google\Model
{
  
  public $count;
  
  public $createTime;
  
  public $filter;
  
  public $name;
  
  public $timeout;
  
  public $tracesize;
  
  public $validity;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTimeout($timeout)
  {
    $this->timeout = $timeout;
  }
  
  public function getTimeout()
  {
    return $this->timeout;
  }
  
  public function setTracesize($tracesize)
  {
    $this->tracesize = $tracesize;
  }
  
  public function getTracesize()
  {
    return $this->tracesize;
  }
  
  public function setValidity($validity)
  {
    $this->validity = $validity;
  }
  
  public function getValidity()
  {
    return $this->validity;
  }
}


class_alias(GoogleCloudApigeeV1DebugSession::class, 'Google_Service_Apigee_GoogleCloudApigeeV1DebugSession');
