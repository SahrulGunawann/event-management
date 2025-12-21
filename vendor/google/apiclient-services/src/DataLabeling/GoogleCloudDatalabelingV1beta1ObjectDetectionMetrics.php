<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1ObjectDetectionMetrics extends \Google\Model
{
  protected $prCurveType = GoogleCloudDatalabelingV1beta1PrCurve::class;
  protected $prCurveDataType = '';

  
  public function setPrCurve(GoogleCloudDatalabelingV1beta1PrCurve $prCurve)
  {
    $this->prCurve = $prCurve;
  }
  
  public function getPrCurve()
  {
    return $this->prCurve;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1ObjectDetectionMetrics::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1ObjectDetectionMetrics');
