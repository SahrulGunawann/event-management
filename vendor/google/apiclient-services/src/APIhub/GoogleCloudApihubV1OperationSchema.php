<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1OperationSchema extends \Google\Model
{
  
  public $jsonSchema;

  
  public function setJsonSchema($jsonSchema)
  {
    $this->jsonSchema = $jsonSchema;
  }
  
  public function getJsonSchema()
  {
    return $this->jsonSchema;
  }
}


class_alias(GoogleCloudApihubV1OperationSchema::class, 'Google_Service_APIhub_GoogleCloudApihubV1OperationSchema');
