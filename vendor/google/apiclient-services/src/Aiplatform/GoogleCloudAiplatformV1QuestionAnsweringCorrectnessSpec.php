<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1QuestionAnsweringCorrectnessSpec extends \Google\Model
{
  
  public $useReference;
  
  public $version;

  
  public function setUseReference($useReference)
  {
    $this->useReference = $useReference;
  }
  
  public function getUseReference()
  {
    return $this->useReference;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleCloudAiplatformV1QuestionAnsweringCorrectnessSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1QuestionAnsweringCorrectnessSpec');
