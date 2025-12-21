<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelMonitoringObjectiveConfigExplanationConfigExplanationBaseline extends \Google\Model
{
  
  public const PREDICTION_FORMAT_PREDICTION_FORMAT_UNSPECIFIED = 'PREDICTION_FORMAT_UNSPECIFIED';
  
  public const PREDICTION_FORMAT_JSONL = 'JSONL';
  
  public const PREDICTION_FORMAT_BIGQUERY = 'BIGQUERY';
  protected $bigqueryType = GoogleCloudAiplatformV1BigQueryDestination::class;
  protected $bigqueryDataType = '';
  protected $gcsType = GoogleCloudAiplatformV1GcsDestination::class;
  protected $gcsDataType = '';
  
  public $predictionFormat;

  
  public function setBigquery(GoogleCloudAiplatformV1BigQueryDestination $bigquery)
  {
    $this->bigquery = $bigquery;
  }
  
  public function getBigquery()
  {
    return $this->bigquery;
  }
  
  public function setGcs(GoogleCloudAiplatformV1GcsDestination $gcs)
  {
    $this->gcs = $gcs;
  }
  
  public function getGcs()
  {
    return $this->gcs;
  }
  
  public function setPredictionFormat($predictionFormat)
  {
    $this->predictionFormat = $predictionFormat;
  }
  
  public function getPredictionFormat()
  {
    return $this->predictionFormat;
  }
}


class_alias(GoogleCloudAiplatformV1ModelMonitoringObjectiveConfigExplanationConfigExplanationBaseline::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelMonitoringObjectiveConfigExplanationConfigExplanationBaseline');
