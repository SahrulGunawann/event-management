<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ApiDocDocumentationResponse extends \Google\Model
{
  protected $dataType = GoogleCloudApigeeV1ApiDocDocumentation::class;
  protected $dataDataType = '';
  
  public $errorCode;
  
  public $message;
  
  public $requestId;
  
  public $status;

  
  public function setData(GoogleCloudApigeeV1ApiDocDocumentation $data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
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


class_alias(GoogleCloudApigeeV1ApiDocDocumentationResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ApiDocDocumentationResponse');
