<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelMonitoringObjectiveConfigTrainingDataset extends \Google\Model
{
  protected $bigquerySourceType = GoogleCloudAiplatformV1BigQuerySource::class;
  protected $bigquerySourceDataType = '';
  
  public $dataFormat;
  
  public $dataset;
  protected $gcsSourceType = GoogleCloudAiplatformV1GcsSource::class;
  protected $gcsSourceDataType = '';
  protected $loggingSamplingStrategyType = GoogleCloudAiplatformV1SamplingStrategy::class;
  protected $loggingSamplingStrategyDataType = '';
  
  public $targetField;

  
  public function setBigquerySource(GoogleCloudAiplatformV1BigQuerySource $bigquerySource)
  {
    $this->bigquerySource = $bigquerySource;
  }
  
  public function getBigquerySource()
  {
    return $this->bigquerySource;
  }
  
  public function setDataFormat($dataFormat)
  {
    $this->dataFormat = $dataFormat;
  }
  
  public function getDataFormat()
  {
    return $this->dataFormat;
  }
  
  public function setDataset($dataset)
  {
    $this->dataset = $dataset;
  }
  
  public function getDataset()
  {
    return $this->dataset;
  }
  
  public function setGcsSource(GoogleCloudAiplatformV1GcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
  
  public function setLoggingSamplingStrategy(GoogleCloudAiplatformV1SamplingStrategy $loggingSamplingStrategy)
  {
    $this->loggingSamplingStrategy = $loggingSamplingStrategy;
  }
  
  public function getLoggingSamplingStrategy()
  {
    return $this->loggingSamplingStrategy;
  }
  
  public function setTargetField($targetField)
  {
    $this->targetField = $targetField;
  }
  
  public function getTargetField()
  {
    return $this->targetField;
  }
}


class_alias(GoogleCloudAiplatformV1ModelMonitoringObjectiveConfigTrainingDataset::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelMonitoringObjectiveConfigTrainingDataset');
