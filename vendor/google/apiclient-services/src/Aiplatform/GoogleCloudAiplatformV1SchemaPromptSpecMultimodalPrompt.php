<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPromptSpecMultimodalPrompt extends \Google\Model
{
  protected $promptMessageType = GoogleCloudAiplatformV1SchemaPromptSpecPromptMessage::class;
  protected $promptMessageDataType = '';

  
  public function setPromptMessage(GoogleCloudAiplatformV1SchemaPromptSpecPromptMessage $promptMessage)
  {
    $this->promptMessage = $promptMessage;
  }
  
  public function getPromptMessage()
  {
    return $this->promptMessage;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPromptSpecMultimodalPrompt::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPromptSpecMultimodalPrompt');
