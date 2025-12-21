<?php


namespace Google\Service\CloudHealthcare;

class OperationMetadata extends \Google\Model
{
  
  public $apiMethodName;
  
  public $cancelRequested;
  protected $counterType = ProgressCounter::class;
  protected $counterDataType = '';
  
  public $createTime;
  
  public $endTime;
  
  public $logsUrl;

  
  public function setApiMethodName($apiMethodName)
  {
    $this->apiMethodName = $apiMethodName;
  }
  
  public function getApiMethodName()
  {
    return $this->apiMethodName;
  }
  
  public function setCancelRequested($cancelRequested)
  {
    $this->cancelRequested = $cancelRequested;
  }
  
  public function getCancelRequested()
  {
    return $this->cancelRequested;
  }
  
  public function setCounter(ProgressCounter $counter)
  {
    $this->counter = $counter;
  }
  
  public function getCounter()
  {
    return $this->counter;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setLogsUrl($logsUrl)
  {
    $this->logsUrl = $logsUrl;
  }
  
  public function getLogsUrl()
  {
    return $this->logsUrl;
  }
}


class_alias(OperationMetadata::class, 'Google_Service_CloudHealthcare_OperationMetadata');
