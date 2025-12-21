<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationRunEvaluationConfigPromptTemplate extends \Google\Model
{
  
  public $gcsUri;
  
  public $promptTemplate;

  
  public function setGcsUri($gcsUri)
  {
    $this->gcsUri = $gcsUri;
  }
  
  public function getGcsUri()
  {
    return $this->gcsUri;
  }
  
  public function setPromptTemplate($promptTemplate)
  {
    $this->promptTemplate = $promptTemplate;
  }
  
  public function getPromptTemplate()
  {
    return $this->promptTemplate;
  }
}


class_alias(GoogleCloudAiplatformV1EvaluationRunEvaluationConfigPromptTemplate::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationRunEvaluationConfigPromptTemplate');
