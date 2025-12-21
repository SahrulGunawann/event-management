<?php


namespace Google\Service\FirebaseDataConnect;

class ListSchemasResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $schemasType = Schema::class;
  protected $schemasDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSchemas($schemas)
  {
    $this->schemas = $schemas;
  }
  
  public function getSchemas()
  {
    return $this->schemas;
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


class_alias(ListSchemasResponse::class, 'Google_Service_FirebaseDataConnect_ListSchemasResponse');
