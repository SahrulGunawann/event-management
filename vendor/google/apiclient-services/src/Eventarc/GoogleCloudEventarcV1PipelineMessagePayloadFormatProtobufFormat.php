<?php


namespace Google\Service\Eventarc;

class GoogleCloudEventarcV1PipelineMessagePayloadFormatProtobufFormat extends \Google\Model
{
  
  public $schemaDefinition;

  
  public function setSchemaDefinition($schemaDefinition)
  {
    $this->schemaDefinition = $schemaDefinition;
  }
  
  public function getSchemaDefinition()
  {
    return $this->schemaDefinition;
  }
}


class_alias(GoogleCloudEventarcV1PipelineMessagePayloadFormatProtobufFormat::class, 'Google_Service_Eventarc_GoogleCloudEventarcV1PipelineMessagePayloadFormatProtobufFormat');
