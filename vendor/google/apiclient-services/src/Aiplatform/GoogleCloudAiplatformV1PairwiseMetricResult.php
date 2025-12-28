<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PairwiseMetricResult extends \Google\Model
{
  
  public const PAIRWISE_CHOICE_PAIRWISE_CHOICE_UNSPECIFIED = 'PAIRWISE_CHOICE_UNSPECIFIED';
  
  public const PAIRWISE_CHOICE_BASELINE = 'BASELINE';
  
  public const PAIRWISE_CHOICE_CANDIDATE = 'CANDIDATE';
  
  public const PAIRWISE_CHOICE_TIE = 'TIE';
  protected $customOutputType = GoogleCloudAiplatformV1CustomOutput::class;
  protected $customOutputDataType = '';
  
  public $explanation;
  
  public $pairwiseChoice;

  
  public function setCustomOutput(GoogleCloudAiplatformV1CustomOutput $customOutput)
  {
    $this->customOutput = $customOutput;
  }
  
  public function getCustomOutput()
  {
    return $this->customOutput;
  }
  
  public function setExplanation($explanation)
  {
    $this->explanation = $explanation;
  }
  
  public function getExplanation()
  {
    return $this->explanation;
  }
  
  public function setPairwiseChoice($pairwiseChoice)
  {
    $this->pairwiseChoice = $pairwiseChoice;
  }
  
  public function getPairwiseChoice()
  {
    return $this->pairwiseChoice;
  }
}


class_alias(GoogleCloudAiplatformV1PairwiseMetricResult::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PairwiseMetricResult');
