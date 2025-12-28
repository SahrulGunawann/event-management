<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1PrCurve extends \Google\Collection
{
  protected $collection_key = 'confidenceMetricsEntries';
  protected $annotationSpecType = GoogleCloudDatalabelingV1beta1AnnotationSpec::class;
  protected $annotationSpecDataType = '';
  
  public $areaUnderCurve;
  protected $confidenceMetricsEntriesType = GoogleCloudDatalabelingV1beta1ConfidenceMetricsEntry::class;
  protected $confidenceMetricsEntriesDataType = 'array';
  
  public $meanAveragePrecision;

  
  public function setAnnotationSpec(GoogleCloudDatalabelingV1beta1AnnotationSpec $annotationSpec)
  {
    $this->annotationSpec = $annotationSpec;
  }
  
  public function getAnnotationSpec()
  {
    return $this->annotationSpec;
  }
  
  public function setAreaUnderCurve($areaUnderCurve)
  {
    $this->areaUnderCurve = $areaUnderCurve;
  }
  
  public function getAreaUnderCurve()
  {
    return $this->areaUnderCurve;
  }
  
  public function setConfidenceMetricsEntries($confidenceMetricsEntries)
  {
    $this->confidenceMetricsEntries = $confidenceMetricsEntries;
  }
  
  public function getConfidenceMetricsEntries()
  {
    return $this->confidenceMetricsEntries;
  }
  
  public function setMeanAveragePrecision($meanAveragePrecision)
  {
    $this->meanAveragePrecision = $meanAveragePrecision;
  }
  
  public function getMeanAveragePrecision()
  {
    return $this->meanAveragePrecision;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1PrCurve::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1PrCurve');
