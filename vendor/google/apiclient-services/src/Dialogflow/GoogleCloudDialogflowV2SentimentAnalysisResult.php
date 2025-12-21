<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2SentimentAnalysisResult extends \Google\Model
{
  protected $queryTextSentimentType = GoogleCloudDialogflowV2Sentiment::class;
  protected $queryTextSentimentDataType = '';

  
  public function setQueryTextSentiment(GoogleCloudDialogflowV2Sentiment $queryTextSentiment)
  {
    $this->queryTextSentiment = $queryTextSentiment;
  }
  
  public function getQueryTextSentiment()
  {
    return $this->queryTextSentiment;
  }
}


class_alias(GoogleCloudDialogflowV2SentimentAnalysisResult::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2SentimentAnalysisResult');
