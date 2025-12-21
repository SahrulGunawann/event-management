<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1ListSchemaVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'schemaVersions';
  
  public $nextPageToken;
  protected $schemaVersionsType = GoogleCloudDocumentaiV1SchemaVersion::class;
  protected $schemaVersionsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSchemaVersions($schemaVersions)
  {
    $this->schemaVersions = $schemaVersions;
  }
  
  public function getSchemaVersions()
  {
    return $this->schemaVersions;
  }
}


class_alias(GoogleCloudDocumentaiV1ListSchemaVersionsResponse::class, 'Google_Service_Document_GoogleCloudDocumentaiV1ListSchemaVersionsResponse');
