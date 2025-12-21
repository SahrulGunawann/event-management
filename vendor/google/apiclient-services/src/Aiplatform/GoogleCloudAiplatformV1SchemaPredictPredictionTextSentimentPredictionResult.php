<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPredictPredictionTextSentimentPredictionResult extends \Google\Model
{
  
  public $sentiment;

  
  public function setSentiment($sentiment)
  {
    $this->sentiment = $sentiment;
  }
  
  public function getSentiment()
  {
    return $this->sentiment;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPredictPredictionTextSentimentPredictionResult::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPredictPredictionTextSentimentPredictionResult');
