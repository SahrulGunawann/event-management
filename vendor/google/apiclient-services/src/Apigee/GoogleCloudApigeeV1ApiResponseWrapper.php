<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ApiResponseWrapper extends \Google\Model
{
  
  public $errorCode;
  
  public $message;
  
  public $requestId;
  
  public $status;

  
  public function setErrorCode($errorCode)
  {
    $this->errorCode = $errorCode;
  }
  
  public function getErrorCode()
  {
    return $this->errorCode;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(GoogleCloudApigeeV1ApiResponseWrapper::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ApiResponseWrapper');
