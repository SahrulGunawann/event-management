<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaModelevaluationMetricsVideoObjectTrackingMetrics extends \Google\Collection
{
  protected $collection_key = 'trackMetrics';
  
  public $boundingBoxMeanAveragePrecision;
  protected $boundingBoxMetricsType = GoogleCloudAiplatformV1SchemaModelevaluationMetricsBoundingBoxMetrics::class;
  protected $boundingBoxMetricsDataType = 'array';
  
  public $evaluatedBoundingBoxCount;
  
  public $evaluatedFrameCount;
  
  public $evaluatedTrackCount;
  
  public $trackMeanAveragePrecision;
  
  public $trackMeanBoundingBoxIou;
  
  public $trackMeanMismatchRate;
  protected $trackMetricsType = GoogleCloudAiplatformV1SchemaModelevaluationMetricsTrackMetrics::class;
  protected $trackMetricsDataType = 'array';

  
  public function setBoundingBoxMeanAveragePrecision($boundingBoxMeanAveragePrecision)
  {
    $this->boundingBoxMeanAveragePrecision = $boundingBoxMeanAveragePrecision;
  }
  
  public function getBoundingBoxMeanAveragePrecision()
  {
    return $this->boundingBoxMeanAveragePrecision;
  }
  
  public function setBoundingBoxMetrics($boundingBoxMetrics)
  {
    $this->boundingBoxMetrics = $boundingBoxMetrics;
  }
  
  public function getBoundingBoxMetrics()
  {
    return $this->boundingBoxMetrics;
  }
  
  public function setEvaluatedBoundingBoxCount($evaluatedBoundingBoxCount)
  {
    $this->evaluatedBoundingBoxCount = $evaluatedBoundingBoxCount;
  }
  
  public function getEvaluatedBoundingBoxCount()
  {
    return $this->evaluatedBoundingBoxCount;
  }
  
  public function setEvaluatedFrameCount($evaluatedFrameCount)
  {
    $this->evaluatedFrameCount = $evaluatedFrameCount;
  }
  
  public function getEvaluatedFrameCount()
  {
    return $this->evaluatedFrameCount;
  }
  
  public function setEvaluatedTrackCount($evaluatedTrackCount)
  {
    $this->evaluatedTrackCount = $evaluatedTrackCount;
  }
  
  public function getEvaluatedTrackCount()
  {
    return $this->evaluatedTrackCount;
  }
  
  public function setTrackMeanAveragePrecision($trackMeanAveragePrecision)
  {
    $this->trackMeanAveragePrecision = $trackMeanAveragePrecision;
  }
  
  public function getTrackMeanAveragePrecision()
  {
    return $this->trackMeanAveragePrecision;
  }
  
  public function setTrackMeanBoundingBoxIou($trackMeanBoundingBoxIou)
  {
    $this->trackMeanBoundingBoxIou = $trackMeanBoundingBoxIou;
  }
  
  public function getTrackMeanBoundingBoxIou()
  {
    return $this->trackMeanBoundingBoxIou;
  }
  
  public function setTrackMeanMismatchRate($trackMeanMismatchRate)
  {
    $this->trackMeanMismatchRate = $trackMeanMismatchRate;
  }
  
  public function getTrackMeanMismatchRate()
  {
    return $this->trackMeanMismatchRate;
  }
  
  public function setTrackMetrics($trackMetrics)
  {
    $this->trackMetrics = $trackMetrics;
  }
  
  public function getTrackMetrics()
  {
    return $this->trackMetrics;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaModelevaluationMetricsVideoObjectTrackingMetrics::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaModelevaluationMetricsVideoObjectTrackingMetrics');
