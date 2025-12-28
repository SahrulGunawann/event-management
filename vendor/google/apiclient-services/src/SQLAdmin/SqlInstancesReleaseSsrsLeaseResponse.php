<?php


namespace Google\Service\SQLAdmin;

class SqlInstancesReleaseSsrsLeaseResponse extends \Google\Model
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


class_alias(SqlInstancesReleaseSsrsLeaseResponse::class, 'Google_Service_SQLAdmin_SqlInstancesReleaseSsrsLeaseResponse');
