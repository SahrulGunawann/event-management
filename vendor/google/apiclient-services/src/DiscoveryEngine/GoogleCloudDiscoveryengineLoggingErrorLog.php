<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineLoggingErrorLog extends \Google\Model
{
  protected $connectorRunPayloadType = GoogleCloudDiscoveryengineLoggingConnectorRunErrorContext::class;
  protected $connectorRunPayloadDataType = '';
  protected $contextType = GoogleCloudDiscoveryengineLoggingErrorContext::class;
  protected $contextDataType = '';
  protected $importPayloadType = GoogleCloudDiscoveryengineLoggingImportErrorContext::class;
  protected $importPayloadDataType = '';
  
  public $message;
  
  public $requestPayload;
  
  public $responsePayload;
  protected $serviceContextType = GoogleCloudDiscoveryengineLoggingServiceContext::class;
  protected $serviceContextDataType = '';
  protected $statusType = GoogleRpcStatus::class;
  protected $statusDataType = '';

  
  public function setConnectorRunPayload(GoogleCloudDiscoveryengineLoggingConnectorRunErrorContext $connectorRunPayload)
  {
    $this->connectorRunPayload = $connectorRunPayload;
  }
  
  public function getConnectorRunPayload()
  {
    return $this->connectorRunPayload;
  }
  
  public function setContext(GoogleCloudDiscoveryengineLoggingErrorContext $context)
  {
    $this->context = $context;
  }
  
  public function getContext()
  {
    return $this->context;
  }
  
  public function setImportPayload(GoogleCloudDiscoveryengineLoggingImportErrorContext $importPayload)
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
  
  public function setServiceContext(GoogleCloudDiscoveryengineLoggingServiceContext $serviceContext)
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


class_alias(GoogleCloudDiscoveryengineLoggingErrorLog::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineLoggingErrorLog');
