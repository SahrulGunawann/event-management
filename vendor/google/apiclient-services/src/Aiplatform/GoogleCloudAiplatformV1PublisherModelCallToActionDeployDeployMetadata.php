<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PublisherModelCallToActionDeployDeployMetadata extends \Google\Model
{
  
  public $labels;
  
  public $sampleRequest;

  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setSampleRequest($sampleRequest)
  {
    $this->sampleRequest = $sampleRequest;
  }
  
  public function getSampleRequest()
  {
    return $this->sampleRequest;
  }
}


class_alias(GoogleCloudAiplatformV1PublisherModelCallToActionDeployDeployMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PublisherModelCallToActionDeployDeployMetadata');
