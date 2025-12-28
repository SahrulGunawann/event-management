<?php


namespace Google\Service\Directory;

class Schemas extends \Google\Collection
{
  protected $collection_key = 'schemas';
  
  public $etag;
  
  public $kind;
  protected $schemasType = Schema::class;
  protected $schemasDataType = 'array';

  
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
  
  public function setSchemas($schemas)
  {
    $this->schemas = $schemas;
  }
  
  public function getSchemas()
  {
    return $this->schemas;
  }
}


class_alias(Schemas::class, 'Google_Service_Directory_Schemas');
