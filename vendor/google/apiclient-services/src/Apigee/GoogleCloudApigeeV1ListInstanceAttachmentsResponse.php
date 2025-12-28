<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListInstanceAttachmentsResponse extends \Google\Collection
{
  protected $collection_key = 'attachments';
  protected $attachmentsType = GoogleCloudApigeeV1InstanceAttachment::class;
  protected $attachmentsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAttachments($attachments)
  {
    $this->attachments = $attachments;
  }
  
  public function getAttachments()
  {
    return $this->attachments;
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


class_alias(GoogleCloudApigeeV1ListInstanceAttachmentsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListInstanceAttachmentsResponse');
