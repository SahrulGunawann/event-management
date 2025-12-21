<?php


namespace Google\Service\SQLAdmin;

class SqlInstancesAcquireSsrsLeaseResponse extends \Google\Model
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


class_alias(SqlInstancesAcquireSsrsLeaseResponse::class, 'Google_Service_SQLAdmin_SqlInstancesAcquireSsrsLeaseResponse');
