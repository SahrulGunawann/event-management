<?php


namespace Google\Service\ShoppingContent;

class SettlementtransactionsListResponse extends \Google\Collection
{
  protected $collection_key = 'resources';
  
  public $kind;
  
  public $nextPageToken;
  protected $resourcesType = SettlementTransaction::class;
  protected $resourcesDataType = 'array';

  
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
  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
}


class_alias(SettlementtransactionsListResponse::class, 'Google_Service_ShoppingContent_SettlementtransactionsListResponse');
