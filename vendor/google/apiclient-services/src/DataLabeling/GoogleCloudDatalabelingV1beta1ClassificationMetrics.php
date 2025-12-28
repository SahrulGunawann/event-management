<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1ClassificationMetrics extends \Google\Model
{
  protected $confusionMatrixType = GoogleCloudDatalabelingV1beta1ConfusionMatrix::class;
  protected $confusionMatrixDataType = '';
  protected $prCurveType = GoogleCloudDatalabelingV1beta1PrCurve::class;
  protected $prCurveDataType = '';

  
  public function setConfusionMatrix(GoogleCloudDatalabelingV1beta1ConfusionMatrix $confusionMatrix)
  {
    $this->confusionMatrix = $confusionMatrix;
  }
  
  public function getConfusionMatrix()
  {
    return $this->confusionMatrix;
  }
  
  public function setPrCurve(GoogleCloudDatalabelingV1beta1PrCurve $prCurve)
  {
    $this->prCurve = $prCurve;
  }
  
  public function getPrCurve()
  {
    return $this->prCurve;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1ClassificationMetrics::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1ClassificationMetrics');
