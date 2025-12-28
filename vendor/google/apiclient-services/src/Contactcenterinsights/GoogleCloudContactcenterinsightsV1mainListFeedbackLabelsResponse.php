<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainListFeedbackLabelsResponse extends \Google\Collection
{
  protected $collection_key = 'feedbackLabels';
  protected $feedbackLabelsType = GoogleCloudContactcenterinsightsV1mainFeedbackLabel::class;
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


class_alias(GoogleCloudContactcenterinsightsV1mainListFeedbackLabelsResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainListFeedbackLabelsResponse');
