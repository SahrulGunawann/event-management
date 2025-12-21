<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1DeleteResponse extends \Google\Model
{
  
  public $errorCode;
  
  public $gcpResource;
  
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
  
  public function setGcpResource($gcpResource)
  {
    $this->gcpResource = $gcpResource;
  }
  
  public function getGcpResource()
  {
    return $this->gcpResource;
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


class_alias(GoogleCloudApigeeV1DeleteResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1DeleteResponse');
