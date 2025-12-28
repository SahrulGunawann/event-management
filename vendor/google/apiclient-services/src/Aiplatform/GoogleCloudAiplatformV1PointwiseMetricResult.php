<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PointwiseMetricResult extends \Google\Model
{
  protected $customOutputType = GoogleCloudAiplatformV1CustomOutput::class;
  protected $customOutputDataType = '';
  
  public $explanation;
  
  public $score;

  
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
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
}


class_alias(GoogleCloudAiplatformV1PointwiseMetricResult::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PointwiseMetricResult');
