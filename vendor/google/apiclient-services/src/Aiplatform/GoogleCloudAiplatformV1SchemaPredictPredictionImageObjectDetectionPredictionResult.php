<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPredictPredictionImageObjectDetectionPredictionResult extends \Google\Collection
{
  protected $collection_key = 'ids';
  
  public $bboxes;
  
  public $confidences;
  
  public $displayNames;
  
  public $ids;

  
  public function setBboxes($bboxes)
  {
    $this->bboxes = $bboxes;
  }
  
  public function getBboxes()
  {
    return $this->bboxes;
  }
  
  public function setConfidences($confidences)
  {
    $this->confidences = $confidences;
  }
  
  public function getConfidences()
  {
    return $this->confidences;
  }
  
  public function setDisplayNames($displayNames)
  {
    $this->displayNames = $displayNames;
  }
  
  public function getDisplayNames()
  {
    return $this->displayNames;
  }
  
  public function setIds($ids)
  {
    $this->ids = $ids;
  }
  
  public function getIds()
  {
    return $this->ids;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPredictPredictionImageObjectDetectionPredictionResult::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPredictPredictionImageObjectDetectionPredictionResult');
