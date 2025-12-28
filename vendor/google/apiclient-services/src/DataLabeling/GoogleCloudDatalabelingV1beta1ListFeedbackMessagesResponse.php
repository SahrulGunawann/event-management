<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1ListFeedbackMessagesResponse extends \Google\Collection
{
  protected $collection_key = 'feedbackMessages';
  protected $feedbackMessagesType = GoogleCloudDatalabelingV1beta1FeedbackMessage::class;
  protected $feedbackMessagesDataType = 'array';
  
  public $nextPageToken;

  
  public function setFeedbackMessages($feedbackMessages)
  {
    $this->feedbackMessages = $feedbackMessages;
  }
  
  public function getFeedbackMessages()
  {
    return $this->feedbackMessages;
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


class_alias(GoogleCloudDatalabelingV1beta1ListFeedbackMessagesResponse::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1ListFeedbackMessagesResponse');
