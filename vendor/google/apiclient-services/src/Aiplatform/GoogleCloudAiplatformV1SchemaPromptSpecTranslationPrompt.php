<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPromptSpecTranslationPrompt extends \Google\Model
{
  protected $exampleType = GoogleCloudAiplatformV1SchemaPromptSpecTranslationExample::class;
  protected $exampleDataType = '';
  protected $optionType = GoogleCloudAiplatformV1SchemaPromptSpecTranslationOption::class;
  protected $optionDataType = '';
  protected $promptMessageType = GoogleCloudAiplatformV1SchemaPromptSpecPromptMessage::class;
  protected $promptMessageDataType = '';
  
  public $sourceLanguageCode;
  
  public $targetLanguageCode;

  
  public function setExample(GoogleCloudAiplatformV1SchemaPromptSpecTranslationExample $example)
  {
    $this->example = $example;
  }
  
  public function getExample()
  {
    return $this->example;
  }
  
  public function setOption(GoogleCloudAiplatformV1SchemaPromptSpecTranslationOption $option)
  {
    $this->option = $option;
  }
  
  public function getOption()
  {
    return $this->option;
  }
  
  public function setPromptMessage(GoogleCloudAiplatformV1SchemaPromptSpecPromptMessage $promptMessage)
  {
    $this->promptMessage = $promptMessage;
  }
  
  public function getPromptMessage()
  {
    return $this->promptMessage;
  }
  
  public function setSourceLanguageCode($sourceLanguageCode)
  {
    $this->sourceLanguageCode = $sourceLanguageCode;
  }
  
  public function getSourceLanguageCode()
  {
    return $this->sourceLanguageCode;
  }
  
  public function setTargetLanguageCode($targetLanguageCode)
  {
    $this->targetLanguageCode = $targetLanguageCode;
  }
  
  public function getTargetLanguageCode()
  {
    return $this->targetLanguageCode;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPromptSpecTranslationPrompt::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPromptSpecTranslationPrompt');
