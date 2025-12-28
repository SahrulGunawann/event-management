<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPredictPredictionClassificationPredictionResult extends \Google\Collection
{
  protected $collection_key = 'ids';
  
  public $confidences;
  
  public $displayNames;
  
  public $ids;

  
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


class_alias(GoogleCloudAiplatformV1SchemaPredictPredictionClassificationPredictionResult::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPredictPredictionClassificationPredictionResult');
