<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1GraphqlDocumentation extends \Google\Model
{
  
  public $endpointUri;
  protected $schemaType = GoogleCloudApigeeV1DocumentationFile::class;
  protected $schemaDataType = '';

  
  public function setEndpointUri($endpointUri)
  {
    $this->endpointUri = $endpointUri;
  }
  
  public function getEndpointUri()
  {
    return $this->endpointUri;
  }
  
  public function setSchema(GoogleCloudApigeeV1DocumentationFile $schema)
  {
    $this->schema = $schema;
  }
  
  public function getSchema()
  {
    return $this->schema;
  }
}


class_alias(GoogleCloudApigeeV1GraphqlDocumentation::class, 'Google_Service_Apigee_GoogleCloudApigeeV1GraphqlDocumentation');
