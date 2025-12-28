<?php


namespace Google\Service\Storage;

class Policy extends \Google\Collection
{
  protected $collection_key = 'bindings';
  protected $bindingsType = PolicyBindings::class;
  protected $bindingsDataType = 'array';
  
  public $etag;
  
  public $kind;
  
  public $resourceId;
  
  public $version;

  
  public function setBindings($bindings)
  {
    $this->bindings = $bindings;
  }
  
  public function getBindings()
  {
    return $this->bindings;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setResourceId($resourceId)
  {
    $this->resourceId = $resourceId;
  }
  
  public function getResourceId()
  {
    return $this->resourceId;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(Policy::class, 'Google_Service_Storage_Policy');
