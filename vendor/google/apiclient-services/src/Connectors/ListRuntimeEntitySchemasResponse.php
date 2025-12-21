<?php


namespace Google\Service\Connectors;

class ListRuntimeEntitySchemasResponse extends \Google\Collection
{
  protected $collection_key = 'runtimeEntitySchemas';
  
  public $nextPageToken;
  protected $runtimeEntitySchemasType = RuntimeEntitySchema::class;
  protected $runtimeEntitySchemasDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRuntimeEntitySchemas($runtimeEntitySchemas)
  {
    $this->runtimeEntitySchemas = $runtimeEntitySchemas;
  }
  
  public function getRuntimeEntitySchemas()
  {
    return $this->runtimeEntitySchemas;
  }
}


class_alias(ListRuntimeEntitySchemasResponse::class, 'Google_Service_Connectors_ListRuntimeEntitySchemasResponse');
