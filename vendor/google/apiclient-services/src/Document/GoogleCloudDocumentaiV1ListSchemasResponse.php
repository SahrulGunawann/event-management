<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1ListSchemasResponse extends \Google\Collection
{
  protected $collection_key = 'schemas';
  
  public $nextPageToken;
  protected $schemasType = GoogleCloudDocumentaiV1NextSchema::class;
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


class_alias(GoogleCloudDocumentaiV1ListSchemasResponse::class, 'Google_Service_Document_GoogleCloudDocumentaiV1ListSchemasResponse');
