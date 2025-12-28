<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTablesDatasetMetadata extends \Google\Model
{
  protected $inputConfigType = GoogleCloudAiplatformV1SchemaTablesDatasetMetadataInputConfig::class;
  protected $inputConfigDataType = '';

  
  public function setInputConfig(GoogleCloudAiplatformV1SchemaTablesDatasetMetadataInputConfig $inputConfig)
  {
    $this->inputConfig = $inputConfig;
  }
  
  public function getInputConfig()
  {
    return $this->inputConfig;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaTablesDatasetMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTablesDatasetMetadata');
