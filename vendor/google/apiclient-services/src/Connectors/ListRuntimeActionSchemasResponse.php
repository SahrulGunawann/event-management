<?php


namespace Google\Service\Connectors;

class ListRuntimeActionSchemasResponse extends \Google\Collection
{
  protected $collection_key = 'runtimeActionSchemas';
  
  public $nextPageToken;
  protected $runtimeActionSchemasType = RuntimeActionSchema::class;
  protected $runtimeActionSchemasDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRuntimeActionSchemas($runtimeActionSchemas)
  {
    $this->runtimeActionSchemas = $runtimeActionSchemas;
  }
  
  public function getRuntimeActionSchemas()
  {
    return $this->runtimeActionSchemas;
  }
}


class_alias(ListRuntimeActionSchemasResponse::class, 'Google_Service_Connectors_ListRuntimeActionSchemasResponse');
