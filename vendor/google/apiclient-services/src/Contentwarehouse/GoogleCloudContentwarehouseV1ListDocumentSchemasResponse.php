<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1ListDocumentSchemasResponse extends \Google\Collection
{
  protected $collection_key = 'documentSchemas';
  protected $documentSchemasType = GoogleCloudContentwarehouseV1DocumentSchema::class;
  protected $documentSchemasDataType = 'array';
  
  public $nextPageToken;

  
  public function setDocumentSchemas($documentSchemas)
  {
    $this->documentSchemas = $documentSchemas;
  }
  
  public function getDocumentSchemas()
  {
    return $this->documentSchemas;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudContentwarehouseV1ListDocumentSchemasResponse::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1ListDocumentSchemasResponse');
