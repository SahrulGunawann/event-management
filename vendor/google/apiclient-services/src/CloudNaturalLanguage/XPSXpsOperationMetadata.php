<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSXpsOperationMetadata extends \Google\Model
{
  
  public $exampleCount;
  protected $reportingMetricsType = XPSReportingMetrics::class;
  protected $reportingMetricsDataType = '';
  protected $tablesTrainingOperationMetadataType = XPSTablesTrainingOperationMetadata::class;
  protected $tablesTrainingOperationMetadataDataType = '';
  protected $videoBatchPredictOperationMetadataType = XPSVideoBatchPredictOperationMetadata::class;
  protected $videoBatchPredictOperationMetadataDataType = '';
  protected $videoTrainingOperationMetadataType = XPSVideoTrainingOperationMetadata::class;
  protected $videoTrainingOperationMetadataDataType = '';
  protected $visionTrainingOperationMetadataType = XPSVisionTrainingOperationMetadata::class;
  protected $visionTrainingOperationMetadataDataType = '';

  
  public function setExampleCount($exampleCount)
  {
    $this->exampleCount = $exampleCount;
  }
  
  public function getExampleCount()
  {
    return $this->exampleCount;
  }
  
  public function setReportingMetrics(XPSReportingMetrics $reportingMetrics)
  {
    $this->reportingMetrics = $reportingMetrics;
  }
  
  public function getReportingMetrics()
  {
    return $this->reportingMetrics;
  }
  
  public function setTablesTrainingOperationMetadata(XPSTablesTrainingOperationMetadata $tablesTrainingOperationMetadata)
  {
    $this->tablesTrainingOperationMetadata = $tablesTrainingOperationMetadata;
  }
  
  public function getTablesTrainingOperationMetadata()
  {
    return $this->tablesTrainingOperationMetadata;
  }
  
  public function setVideoBatchPredictOperationMetadata(XPSVideoBatchPredictOperationMetadata $videoBatchPredictOperationMetadata)
  {
    $this->videoBatchPredictOperationMetadata = $videoBatchPredictOperationMetadata;
  }
  
  public function getVideoBatchPredictOperationMetadata()
  {
    return $this->videoBatchPredictOperationMetadata;
  }
  
  public function setVideoTrainingOperationMetadata(XPSVideoTrainingOperationMetadata $videoTrainingOperationMetadata)
  {
    $this->videoTrainingOperationMetadata = $videoTrainingOperationMetadata;
  }
  
  public function getVideoTrainingOperationMetadata()
  {
    return $this->videoTrainingOperationMetadata;
  }
  
  public function setVisionTrainingOperationMetadata(XPSVisionTrainingOperationMetadata $visionTrainingOperationMetadata)
  {
    $this->visionTrainingOperationMetadata = $visionTrainingOperationMetadata;
  }
  
  public function getVisionTrainingOperationMetadata()
  {
    return $this->visionTrainingOperationMetadata;
  }
}


class_alias(XPSXpsOperationMetadata::class, 'Google_Service_CloudNaturalLanguage_XPSXpsOperationMetadata');
