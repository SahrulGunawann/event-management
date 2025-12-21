<?php


namespace Google\Service\ArtifactRegistry;

class ListAttachmentsResponse extends \Google\Collection
{
  protected $collection_key = 'attachments';
  protected $attachmentsType = Attachment::class;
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


class_alias(ListAttachmentsResponse::class, 'Google_Service_ArtifactRegistry_ListAttachmentsResponse');
