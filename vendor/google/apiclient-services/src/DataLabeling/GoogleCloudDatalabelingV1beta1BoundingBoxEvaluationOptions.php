<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1BoundingBoxEvaluationOptions extends \Google\Model
{
  
  public $iouThreshold;

  
  public function setIouThreshold($iouThreshold)
  {
    $this->iouThreshold = $iouThreshold;
  }
  
  public function getIouThreshold()
  {
    return $this->iouThreshold;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1BoundingBoxEvaluationOptions::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1BoundingBoxEvaluationOptions');
