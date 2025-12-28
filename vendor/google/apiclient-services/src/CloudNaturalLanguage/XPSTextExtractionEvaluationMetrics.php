<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSTextExtractionEvaluationMetrics extends \Google\Collection
{
  protected $collection_key = 'confidenceMetricsEntries';
  protected $bestF1ConfidenceMetricsType = XPSConfidenceMetricsEntry::class;
  protected $bestF1ConfidenceMetricsDataType = '';
  protected $confidenceMetricsEntriesType = XPSConfidenceMetricsEntry::class;
  protected $confidenceMetricsEntriesDataType = 'array';
  protected $confusionMatrixType = XPSConfusionMatrix::class;
  protected $confusionMatrixDataType = '';
  protected $perLabelConfidenceMetricsType = XPSConfidenceMetricsEntry::class;
  protected $perLabelConfidenceMetricsDataType = 'map';

  
  public function setBestF1ConfidenceMetrics(XPSConfidenceMetricsEntry $bestF1ConfidenceMetrics)
  {
    $this->bestF1ConfidenceMetrics = $bestF1ConfidenceMetrics;
  }
  
  public function getBestF1ConfidenceMetrics()
  {
    return $this->bestF1ConfidenceMetrics;
  }
  
  public function setConfidenceMetricsEntries($confidenceMetricsEntries)
  {
    $this->confidenceMetricsEntries = $confidenceMetricsEntries;
  }
  
  public function getConfidenceMetricsEntries()
  {
    return $this->confidenceMetricsEntries;
  }
  
  public function setConfusionMatrix(XPSConfusionMatrix $confusionMatrix)
  {
    $this->confusionMatrix = $confusionMatrix;
  }
  
  public function getConfusionMatrix()
  {
    return $this->confusionMatrix;
  }
  
  public function setPerLabelConfidenceMetrics($perLabelConfidenceMetrics)
  {
    $this->perLabelConfidenceMetrics = $perLabelConfidenceMetrics;
  }
  
  public function getPerLabelConfidenceMetrics()
  {
    return $this->perLabelConfidenceMetrics;
  }
}


class_alias(XPSTextExtractionEvaluationMetrics::class, 'Google_Service_CloudNaturalLanguage_XPSTextExtractionEvaluationMetrics');
