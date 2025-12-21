<?php


namespace Google\Service\HomeGraphService;

class QueryResponse extends \Google\Model
{
  protected $payloadType = QueryResponsePayload::class;
  protected $payloadDataType = '';
  
  public $requestId;

  
  public function setPayload(QueryResponsePayload $payload)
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


class_alias(QueryResponse::class, 'Google_Service_HomeGraphService_QueryResponse');
