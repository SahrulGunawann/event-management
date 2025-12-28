<?php


namespace Google\Service\Dfareporting;

class ConnectionTypesListResponse extends \Google\Collection
{
  protected $collection_key = 'connectionTypes';
  protected $connectionTypesType = ConnectionType::class;
  protected $connectionTypesDataType = 'array';
  
  public $kind;

  
  public function setConnectionTypes($connectionTypes)
  {
    $this->connectionTypes = $connectionTypes;
  }
  
  public function getConnectionTypes()
  {
    return $this->connectionTypes;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(ConnectionTypesListResponse::class, 'Google_Service_Dfareporting_ConnectionTypesListResponse');
