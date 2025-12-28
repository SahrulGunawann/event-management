<?php


namespace Google\Service\HomeGraphService;

class SyncResponse extends \Google\Model
{
  protected $payloadType = SyncResponsePayload::class;
  protected $payloadDataType = '';
  
  public $requestId;

  
  public function setPayload(SyncResponsePayload $payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(SyncResponse::class, 'Google_Service_HomeGraphService_SyncResponse');
