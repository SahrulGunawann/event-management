<?php


namespace Google\Service\Dns;

class ResponseHeader extends \Google\Model
{
  
  public $operationId;

  
  public function setOperationId($operationId)
  {
    $this->operationId = $operationId;
  }
  
  public function getOperationId()
  {
    return $this->operationId;
  }
}


class_alias(ResponseHeader::class, 'Google_Service_Dns_ResponseHeader');
