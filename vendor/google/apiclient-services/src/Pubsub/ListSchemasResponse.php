<?php


namespace Google\Service\Pubsub;

class ListSchemasResponse extends \Google\Collection
{
  protected $collection_key = 'schemas';
  
  public $nextPageToken;
  protected $schemasType = Schema::class;
  protected $schemasDataType = 'array';

  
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
}


class_alias(ListSchemasResponse::class, 'Google_Service_Pubsub_ListSchemasResponse');
