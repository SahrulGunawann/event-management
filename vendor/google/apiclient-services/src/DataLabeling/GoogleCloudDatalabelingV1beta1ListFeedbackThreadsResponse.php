<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1ListFeedbackThreadsResponse extends \Google\Collection
{
  protected $collection_key = 'feedbackThreads';
  protected $feedbackThreadsType = GoogleCloudDatalabelingV1beta1FeedbackThread::class;
  protected $feedbackThreadsDataType = 'array';
  
  public $nextPageToken;

  
  public function setFeedbackThreads($feedbackThreads)
  {
    $this->feedbackThreads = $feedbackThreads;
  }
  
  public function getFeedbackThreads()
  {
    return $this->feedbackThreads;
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


class_alias(GoogleCloudDatalabelingV1beta1ListFeedbackThreadsResponse::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1ListFeedbackThreadsResponse');
