<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPredictPredictionTextExtractionPredictionResult extends \Google\Collection
{
  protected $collection_key = 'textSegmentStartOffsets';
  
  public $confidences;
  
  public $displayNames;
  
  public $ids;
  
  public $textSegmentEndOffsets;
  
  public $textSegmentStartOffsets;

  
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
  
  public function setTextSegmentEndOffsets($textSegmentEndOffsets)
  {
    $this->textSegmentEndOffsets = $textSegmentEndOffsets;
  }
  
  public function getTextSegmentEndOffsets()
  {
    return $this->textSegmentEndOffsets;
  }
  
  public function setTextSegmentStartOffsets($textSegmentStartOffsets)
  {
    $this->textSegmentStartOffsets = $textSegmentStartOffsets;
  }
  
  public function getTextSegmentStartOffsets()
  {
    return $this->textSegmentStartOffsets;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPredictPredictionTextExtractionPredictionResult::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPredictPredictionTextExtractionPredictionResult');
