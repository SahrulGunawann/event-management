<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RetrievalMetadata extends \Google\Model
{
  
  public $googleSearchDynamicRetrievalScore;

  
  public function setGoogleSearchDynamicRetrievalScore($googleSearchDynamicRetrievalScore)
  {
    $this->googleSearchDynamicRetrievalScore = $googleSearchDynamicRetrievalScore;
  }
  
  public function getGoogleSearchDynamicRetrievalScore()
  {
    return $this->googleSearchDynamicRetrievalScore;
  }
}


class_alias(GoogleCloudAiplatformV1RetrievalMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RetrievalMetadata');
