<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTextSentimentSavedQueryMetadata extends \Google\Model
{
  
  public $sentimentMax;

  
  public function setSentimentMax($sentimentMax)
  {
    $this->sentimentMax = $sentimentMax;
  }
  
  public function getSentimentMax()
  {
    return $this->sentimentMax;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaTextSentimentSavedQueryMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTextSentimentSavedQueryMetadata');
