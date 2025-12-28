<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1SentimentAnalysisResult extends \Google\Model
{
  protected $queryTextSentimentType = GoogleCloudDialogflowV2beta1Sentiment::class;
  protected $queryTextSentimentDataType = '';

  
  public function setQueryTextSentiment(GoogleCloudDialogflowV2beta1Sentiment $queryTextSentiment)
  {
    $this->queryTextSentiment = $queryTextSentiment;
  }
  
  public function getQueryTextSentiment()
  {
    return $this->queryTextSentiment;
  }
}


class_alias(GoogleCloudDialogflowV2beta1SentimentAnalysisResult::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1SentimentAnalysisResult');
