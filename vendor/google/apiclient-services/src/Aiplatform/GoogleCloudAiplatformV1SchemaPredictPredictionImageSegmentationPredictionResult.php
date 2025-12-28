<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPredictPredictionImageSegmentationPredictionResult extends \Google\Model
{
  
  public $categoryMask;
  
  public $confidenceMask;

  
  public function setCategoryMask($categoryMask)
  {
    $this->categoryMask = $categoryMask;
  }
  
  public function getCategoryMask()
  {
    return $this->categoryMask;
  }
  
  public function setConfidenceMask($confidenceMask)
  {
    $this->confidenceMask = $confidenceMask;
  }
  
  public function getConfidenceMask()
  {
    return $this->confidenceMask;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPredictPredictionImageSegmentationPredictionResult::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPredictPredictionImageSegmentationPredictionResult');
