<?php


namespace Google\Service\Classroom;

class ListAddOnAttachmentsResponse extends \Google\Collection
{
  protected $collection_key = 'addOnAttachments';
  protected $addOnAttachmentsType = AddOnAttachment::class;
  protected $addOnAttachmentsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAddOnAttachments($addOnAttachments)
  {
    $this->addOnAttachments = $addOnAttachments;
  }
  
  public function getAddOnAttachments()
  {
    return $this->addOnAttachments;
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


class_alias(ListAddOnAttachmentsResponse::class, 'Google_Service_Classroom_ListAddOnAttachmentsResponse');
