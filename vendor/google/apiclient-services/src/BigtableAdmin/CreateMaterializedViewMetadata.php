<?php


namespace Google\Service\BigtableAdmin;

class CreateMaterializedViewMetadata extends \Google\Model
{
  
  public $endTime;
  
  public $finishTime;
  protected $originalRequestType = CreateMaterializedViewRequest::class;
  protected $originalRequestDataType = '';
  
  public $requestTime;
  
  public $startTime;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setFinishTime($finishTime)
  {
    $this->finishTime = $finishTime;
  }
  
  public function getFinishTime()
  {
    return $this->finishTime;
  }
  
  public function setOriginalRequest(CreateMaterializedViewRequest $originalRequest)
  {
    $this->originalRequest = $originalRequest;
  }
  
  public function getOriginalRequest()
  {
    return $this->originalRequest;
  }
  
  public function setRequestTime($requestTime)
  {
    $this->requestTime = $requestTime;
  }
  
  public function getRequestTime()
  {
    return $this->requestTime;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(CreateMaterializedViewMetadata::class, 'Google_Service_BigtableAdmin_CreateMaterializedViewMetadata');
