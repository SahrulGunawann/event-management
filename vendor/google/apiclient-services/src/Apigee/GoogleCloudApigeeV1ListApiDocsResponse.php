<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListApiDocsResponse extends \Google\Collection
{
  protected $collection_key = 'data';
  protected $dataType = GoogleCloudApigeeV1ApiDoc::class;
  protected $dataDataType = 'array';
  
  public $errorCode;
  
  public $message;
  
  public $nextPageToken;
  
  public $requestId;
  
  public $status;

  
  public function setData($data)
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
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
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


class_alias(GoogleCloudApigeeV1ListApiDocsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListApiDocsResponse');
