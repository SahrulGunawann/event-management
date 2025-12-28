<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListEnvironmentGroupAttachmentsResponse extends \Google\Collection
{
  protected $collection_key = 'environmentGroupAttachments';
  protected $environmentGroupAttachmentsType = GoogleCloudApigeeV1EnvironmentGroupAttachment::class;
  protected $environmentGroupAttachmentsDataType = 'array';
  
  public $nextPageToken;

  
  public function setEnvironmentGroupAttachments($environmentGroupAttachments)
  {
    $this->environmentGroupAttachments = $environmentGroupAttachments;
  }
  
  public function getEnvironmentGroupAttachments()
  {
    return $this->environmentGroupAttachments;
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


class_alias(GoogleCloudApigeeV1ListEnvironmentGroupAttachmentsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListEnvironmentGroupAttachmentsResponse');
