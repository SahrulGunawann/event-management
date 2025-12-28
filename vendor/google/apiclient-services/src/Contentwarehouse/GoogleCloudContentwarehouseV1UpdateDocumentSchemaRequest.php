<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1UpdateDocumentSchemaRequest extends \Google\Model
{
  protected $documentSchemaType = GoogleCloudContentwarehouseV1DocumentSchema::class;
  protected $documentSchemaDataType = '';

  
  public function setDocumentSchema(GoogleCloudContentwarehouseV1DocumentSchema $documentSchema)
  {
    $this->documentSchema = $documentSchema;
  }
  
  public function getDocumentSchema()
  {
    return $this->documentSchema;
  }
}


class_alias(GoogleCloudContentwarehouseV1UpdateDocumentSchemaRequest::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1UpdateDocumentSchemaRequest');
