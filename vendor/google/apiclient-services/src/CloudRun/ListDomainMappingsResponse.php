<?php


namespace Google\Service\CloudRun;

class ListDomainMappingsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $apiVersion;
  protected $itemsType = DomainMapping::class;
  protected $itemsDataType = 'array';
  
  public $kind;
  protected $metadataType = ListMeta::class;
  protected $metadataDataType = '';
  
  public $unreachable;

  
  public function setApiVersion($apiVersion)
  {
    $this->apiVersion = $apiVersion;
  }
  
  public function getApiVersion()
  {
    return $this->apiVersion;
  }
  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMetadata(ListMeta $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListDomainMappingsResponse::class, 'Google_Service_CloudRun_ListDomainMappingsResponse');
