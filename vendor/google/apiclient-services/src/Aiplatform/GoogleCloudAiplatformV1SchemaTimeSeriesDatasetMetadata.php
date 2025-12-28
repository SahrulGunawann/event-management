<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTimeSeriesDatasetMetadata extends \Google\Model
{
  protected $inputConfigType = GoogleCloudAiplatformV1SchemaTimeSeriesDatasetMetadataInputConfig::class;
  protected $inputConfigDataType = '';
  
  public $timeColumn;
  
  public $timeSeriesIdentifierColumn;

  
  public function setInputConfig(GoogleCloudAiplatformV1SchemaTimeSeriesDatasetMetadataInputConfig $inputConfig)
  {
    $this->inputConfig = $inputConfig;
  }
  
  public function getInputConfig()
  {
    return $this->inputConfig;
  }
  
  public function setTimeColumn($timeColumn)
  {
    $this->timeColumn = $timeColumn;
  }
  
  public function getTimeColumn()
  {
    return $this->timeColumn;
  }
  
  public function setTimeSeriesIdentifierColumn($timeSeriesIdentifierColumn)
  {
    $this->timeSeriesIdentifierColumn = $timeSeriesIdentifierColumn;
  }
  
  public function getTimeSeriesIdentifierColumn()
  {
    return $this->timeSeriesIdentifierColumn;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaTimeSeriesDatasetMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTimeSeriesDatasetMetadata');
