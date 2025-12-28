<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExecutableCode extends \Google\Model
{
  
  public const LANGUAGE_LANGUAGE_UNSPECIFIED = 'LANGUAGE_UNSPECIFIED';
  
  public const LANGUAGE_PYTHON = 'PYTHON';
  
  public $code;
  
  public $language;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setLanguage($language)
  {
    $this->language = $language;
  }
  
  public function getLanguage()
  {
    return $this->language;
  }
}


class_alias(GoogleCloudAiplatformV1ExecutableCode::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExecutableCode');
