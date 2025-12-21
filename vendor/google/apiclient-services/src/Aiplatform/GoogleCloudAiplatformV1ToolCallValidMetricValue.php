<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ToolCallValidMetricValue extends \Google\Model
{
  
  public $score;

  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
}


class_alias(GoogleCloudAiplatformV1ToolCallValidMetricValue::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ToolCallValidMetricValue');
