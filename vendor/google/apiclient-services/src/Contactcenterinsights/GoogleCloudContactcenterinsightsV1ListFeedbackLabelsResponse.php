<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1ListFeedbackLabelsResponse extends \Google\Collection
{
  protected $collection_key = 'feedbackLabels';
  protected $feedbackLabelsType = GoogleCloudContactcenterinsightsV1FeedbackLabel::class;
  protected $feedbackLabelsDataType = 'array';
  
  public $nextPageToken;

  
  public function setFeedbackLabels($feedbackLabels)
  {
    $this->feedbackLabels = $feedbackLabels;
  }
  
  public function getFeedbackLabels()
  {
    return $this->feedbackLabels;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1ListFeedbackLabelsResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1ListFeedbackLabelsResponse');
