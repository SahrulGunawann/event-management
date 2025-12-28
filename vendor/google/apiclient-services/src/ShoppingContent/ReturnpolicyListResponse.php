<?php


namespace Google\Service\ShoppingContent;

class ReturnpolicyListResponse extends \Google\Collection
{
  protected $collection_key = 'resources';
  
  public $kind;
  protected $resourcesType = ReturnPolicy::class;
  protected $resourcesDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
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


class_alias(ReturnpolicyListResponse::class, 'Google_Service_ShoppingContent_ReturnpolicyListResponse');
