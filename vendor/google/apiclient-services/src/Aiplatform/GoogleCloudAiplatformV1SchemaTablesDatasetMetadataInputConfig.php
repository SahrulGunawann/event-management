<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTablesDatasetMetadataInputConfig extends \Google\Model
{
  protected $bigquerySourceType = GoogleCloudAiplatformV1SchemaTablesDatasetMetadataBigQuerySource::class;
  protected $bigquerySourceDataType = '';
  protected $gcsSourceType = GoogleCloudAiplatformV1SchemaTablesDatasetMetadataGcsSource::class;
  protected $gcsSourceDataType = '';

  
  public function setBigquerySource(GoogleCloudAiplatformV1SchemaTablesDatasetMetadataBigQuerySource $bigquerySource)
  {
    $this->bigquerySource = $bigquerySource;
  }
  
  public function getBigquerySource()
  {
    return $this->bigquerySource;
  }
  
  public function setGcsSource(GoogleCloudAiplatformV1SchemaTablesDatasetMetadataGcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaTablesDatasetMetadataInputConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTablesDatasetMetadataInputConfig');
