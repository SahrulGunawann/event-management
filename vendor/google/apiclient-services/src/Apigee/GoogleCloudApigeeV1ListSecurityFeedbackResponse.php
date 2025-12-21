<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListSecurityFeedbackResponse extends \Google\Collection
{
  protected $collection_key = 'securityFeedback';
  
  public $nextPageToken;
  protected $securityFeedbackType = GoogleCloudApigeeV1SecurityFeedback::class;
  protected $securityFeedbackDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSecurityFeedback($securityFeedback)
  {
    $this->securityFeedback = $securityFeedback;
  }
  
  public function getSecurityFeedback()
  {
    return $this->securityFeedback;
  }
}


class_alias(GoogleCloudApigeeV1ListSecurityFeedbackResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListSecurityFeedbackResponse');
