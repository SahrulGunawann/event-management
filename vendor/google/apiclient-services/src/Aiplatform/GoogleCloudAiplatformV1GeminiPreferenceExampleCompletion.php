<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GeminiPreferenceExampleCompletion extends \Google\Model
{
  protected $completionType = GoogleCloudAiplatformV1Content::class;
  protected $completionDataType = '';
  
  public $score;

  
  public function setCompletion(GoogleCloudAiplatformV1Content $completion)
  {
    $this->completion = $completion;
  }
  
  public function getCompletion()
  {
    return $this->completion;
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


class_alias(GoogleCloudAiplatformV1GeminiPreferenceExampleCompletion::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GeminiPreferenceExampleCompletion');
