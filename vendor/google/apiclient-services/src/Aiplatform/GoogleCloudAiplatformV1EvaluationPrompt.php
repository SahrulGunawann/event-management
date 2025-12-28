<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationPrompt extends \Google\Model
{
  protected $promptTemplateDataType = GoogleCloudAiplatformV1EvaluationPromptPromptTemplateData::class;
  protected $promptTemplateDataDataType = '';
  
  public $text;
  
  public $value;

  
  public function setPromptTemplateData(GoogleCloudAiplatformV1EvaluationPromptPromptTemplateData $promptTemplateData)
  {
    $this->promptTemplateData = $promptTemplateData;
  }
  
  public function getPromptTemplateData()
  {
    return $this->promptTemplateData;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleCloudAiplatformV1EvaluationPrompt::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationPrompt');
