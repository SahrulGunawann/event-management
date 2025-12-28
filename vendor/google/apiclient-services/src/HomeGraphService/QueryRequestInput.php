<?php


namespace Google\Service\HomeGraphService;

class QueryRequestInput extends \Google\Model
{
  protected $payloadType = QueryRequestPayload::class;
  protected $payloadDataType = '';

  
  public function setPayload(QueryRequestPayload $payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
}


class_alias(QueryRequestInput::class, 'Google_Service_HomeGraphService_QueryRequestInput');
