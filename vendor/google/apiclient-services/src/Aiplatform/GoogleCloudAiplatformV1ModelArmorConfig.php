<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelArmorConfig extends \Google\Model
{
  
  public $promptTemplateName;
  
  public $responseTemplateName;

  
  public function setPromptTemplateName($promptTemplateName)
  {
    $this->promptTemplateName = $promptTemplateName;
  }
  
  public function getPromptTemplateName()
  {
    return $this->promptTemplateName;
  }
  
  public function setResponseTemplateName($responseTemplateName)
  {
    $this->responseTemplateName = $responseTemplateName;
  }
  
  public function getResponseTemplateName()
  {
    return $this->responseTemplateName;
  }
}


class_alias(GoogleCloudAiplatformV1ModelArmorConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelArmorConfig');
