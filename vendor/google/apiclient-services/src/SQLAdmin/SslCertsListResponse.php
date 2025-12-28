<?php


namespace Google\Service\SQLAdmin;

class SslCertsListResponse extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = SslCert::class;
  protected $itemsDataType = 'array';
  
  public $kind;

  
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
}


class_alias(SslCertsListResponse::class, 'Google_Service_SQLAdmin_SslCertsListResponse');
