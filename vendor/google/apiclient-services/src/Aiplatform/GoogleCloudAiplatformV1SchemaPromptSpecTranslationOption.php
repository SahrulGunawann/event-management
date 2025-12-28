<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPromptSpecTranslationOption extends \Google\Model
{
  
  public $numberOfShots;

  
  public function setNumberOfShots($numberOfShots)
  {
    $this->numberOfShots = $numberOfShots;
  }
  
  public function getNumberOfShots()
  {
    return $this->numberOfShots;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPromptSpecTranslationOption::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPromptSpecTranslationOption');
