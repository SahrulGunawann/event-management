<?php


namespace Google\Service\FirebaseAppDistribution;

class GoogleFirebaseAppdistroV1ListFeedbackReportsResponse extends \Google\Collection
{
  protected $collection_key = 'feedbackReports';
  protected $feedbackReportsType = GoogleFirebaseAppdistroV1FeedbackReport::class;
  protected $feedbackReportsDataType = 'array';
  
  public $nextPageToken;

  
  public function setFeedbackReports($feedbackReports)
  {
    $this->feedbackReports = $feedbackReports;
  }
  
  public function getFeedbackReports()
  {
    return $this->feedbackReports;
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


class_alias(GoogleFirebaseAppdistroV1ListFeedbackReportsResponse::class, 'Google_Service_FirebaseAppDistribution_GoogleFirebaseAppdistroV1ListFeedbackReportsResponse');
