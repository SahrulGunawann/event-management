<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailLoggingErrorLog extends \Google\Model
{
  protected $contextType = GoogleCloudRetailLoggingErrorContext::class;
  protected $contextDataType = '';
  protected $importPayloadType = GoogleCloudRetailLoggingImportErrorContext::class;
  protected $importPayloadDataType = '';
  
  public $message;
  
  public $requestPayload;
  
  public $responsePayload;
  protected $serviceContextType = GoogleCloudRetailLoggingServiceContext::class;
  protected $serviceContextDataType = '';
  protected $statusType = GoogleRpcStatus::class;
  protected $statusDataType = '';

  
  public function setContext(GoogleCloudRetailLoggingErrorContext $context)
  {
    $this->context = $context;
  }
  
  public function getContext()
  {
    return $this->context;
  }
  
  public function setImportPayload(GoogleCloudRetailLoggingImportErrorContext $importPayload)
  {
    $this->importPayload = $importPayload;
  }
  
  public function getImportPayload()
  {
    return $this->importPayload;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setRequestPayload($requestPayload)
  {
    $this->requestPayload = $requestPayload;
  }
  
  public function getRequestPayload()
  {
    return $this->requestPayload;
  }
  
  public function setResponsePayload($responsePayload)
  {
    $this->responsePayload = $responsePayload;
  }
  
  public function getResponsePayload()
  {
    return $this->responsePayload;
  }
  
  public function setServiceContext(GoogleCloudRetailLoggingServiceContext $serviceContext)
  {
    $this->serviceContext = $serviceContext;
  }
  
  public function getServiceContext()
  {
    return $this->serviceContext;
  }
  
  public function setStatus(GoogleRpcStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(GoogleCloudRetailLoggingErrorLog::class, 'Google_Service_CloudRetail_GoogleCloudRetailLoggingErrorLog');
