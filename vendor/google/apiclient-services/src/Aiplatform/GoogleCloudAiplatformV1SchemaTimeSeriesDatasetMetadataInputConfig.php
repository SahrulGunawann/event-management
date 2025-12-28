<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTimeSeriesDatasetMetadataInputConfig extends \Google\Model
{
  protected $bigquerySourceType = GoogleCloudAiplatformV1SchemaTimeSeriesDatasetMetadataBigQuerySource::class;
  protected $bigquerySourceDataType = '';
  protected $gcsSourceType = GoogleCloudAiplatformV1SchemaTimeSeriesDatasetMetadataGcsSource::class;
  protected $gcsSourceDataType = '';

  
  public function setBigquerySource(GoogleCloudAiplatformV1SchemaTimeSeriesDatasetMetadataBigQuerySource $bigquerySource)
  {
    $this->bigquerySource = $bigquerySource;
  }
  
  public function getBigquerySource()
  {
    return $this->bigquerySource;
  }
  
  public function setGcsSource(GoogleCloudAiplatformV1SchemaTimeSeriesDatasetMetadataGcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaTimeSeriesDatasetMetadataInputConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTimeSeriesDatasetMetadataInputConfig');
