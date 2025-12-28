<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaImageDatasetMetadata extends \Google\Model
{
  
  public $dataItemSchemaUri;
  
  public $gcsBucket;

  
  public function setDataItemSchemaUri($dataItemSchemaUri)
  {
    $this->dataItemSchemaUri = $dataItemSchemaUri;
  }
  
  public function getDataItemSchemaUri()
  {
    return $this->dataItemSchemaUri;
  }
  
  public function setGcsBucket($gcsBucket)
  {
    $this->gcsBucket = $gcsBucket;
  }
  
  public function getGcsBucket()
  {
    return $this->gcsBucket;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaImageDatasetMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaImageDatasetMetadata');
