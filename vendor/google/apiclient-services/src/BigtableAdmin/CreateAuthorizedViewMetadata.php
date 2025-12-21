<?php


namespace Google\Service\BigtableAdmin;

class CreateAuthorizedViewMetadata extends \Google\Model
{
  
  public $finishTime;
  protected $originalRequestType = CreateAuthorizedViewRequest::class;
  protected $originalRequestDataType = '';
  
  public $requestTime;

  
  public function setFinishTime($finishTime)
  {
    $this->finishTime = $finishTime;
  }
  
  public function getFinishTime()
  {
    return $this->finishTime;
  }
  
  public function setOriginalRequest(CreateAuthorizedViewRequest $originalRequest)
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
}


class_alias(CreateAuthorizedViewMetadata::class, 'Google_Service_BigtableAdmin_CreateAuthorizedViewMetadata');
