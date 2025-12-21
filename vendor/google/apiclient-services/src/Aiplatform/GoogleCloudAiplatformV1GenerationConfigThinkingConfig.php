<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GenerationConfigThinkingConfig extends \Google\Model
{
  
  public const THINKING_LEVEL_THINKING_LEVEL_UNSPECIFIED = 'THINKING_LEVEL_UNSPECIFIED';
  
  public const THINKING_LEVEL_LOW = 'LOW';
  
  public const THINKING_LEVEL_HIGH = 'HIGH';
  
  public $includeThoughts;
  
  public $thinkingBudget;
  
  public $thinkingLevel;

  
  public function setIncludeThoughts($includeThoughts)
  {
    $this->includeThoughts = $includeThoughts;
  }
  
  public function getIncludeThoughts()
  {
    return $this->includeThoughts;
  }
  
  public function setThinkingBudget($thinkingBudget)
  {
    $this->thinkingBudget = $thinkingBudget;
  }
  
  public function getThinkingBudget()
  {
    return $this->thinkingBudget;
  }
  
  public function setThinkingLevel($thinkingLevel)
  {
    $this->thinkingLevel = $thinkingLevel;
  }
  
  public function getThinkingLevel()
  {
    return $this->thinkingLevel;
  }
}


class_alias(GoogleCloudAiplatformV1GenerationConfigThinkingConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GenerationConfigThinkingConfig');
