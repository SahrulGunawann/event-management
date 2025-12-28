<?php


namespace Google\Service\Dns;

class ManagedZoneOperationsListResponse extends \Google\Collection
{
  protected $collection_key = 'operations';
  
  public $kind;
  
  public $nextPageToken;
  protected $operationsType = Operation::class;
  protected $operationsDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setOperations($operations)
  {
    $this->operations = $operations;
  }
  
  public function getOperations()
  {
    return $this->operations;
  }
}


class_alias(ManagedZoneOperationsListResponse::class, 'Google_Service_Dns_ManagedZoneOperationsListResponse');
