<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1GenerateSchemaVersionResponse extends \Google\Model
{
  protected $schemaVersionType = GoogleCloudDocumentaiV1SchemaVersion::class;
  protected $schemaVersionDataType = '';

  
  public function setSchemaVersion(GoogleCloudDocumentaiV1SchemaVersion $schemaVersion)
  {
    $this->schemaVersion = $schemaVersion;
  }
  
  public function getSchemaVersion()
  {
    return $this->schemaVersion;
  }
}


class_alias(GoogleCloudDocumentaiV1GenerateSchemaVersionResponse::class, 'Google_Service_Document_GoogleCloudDocumentaiV1GenerateSchemaVersionResponse');
