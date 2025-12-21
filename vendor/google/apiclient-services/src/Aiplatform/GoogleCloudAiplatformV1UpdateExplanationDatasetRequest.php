<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1UpdateExplanationDatasetRequest extends \Google\Model
{
  protected $examplesType = GoogleCloudAiplatformV1Examples::class;
  protected $examplesDataType = '';

  
  public function setExamples(GoogleCloudAiplatformV1Examples $examples)
  {
    $this->examples = $examples;
  }
  
  public function getExamples()
  {
    return $this->examples;
  }
}


class_alias(GoogleCloudAiplatformV1UpdateExplanationDatasetRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1UpdateExplanationDatasetRequest');
