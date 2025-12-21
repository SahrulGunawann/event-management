<?php


namespace Google\Service\AppHub;

class ListServiceProjectAttachmentsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $serviceProjectAttachmentsType = ServiceProjectAttachment::class;
  protected $serviceProjectAttachmentsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setServiceProjectAttachments($serviceProjectAttachments)
  {
    $this->serviceProjectAttachments = $serviceProjectAttachments;
  }
  
  public function getServiceProjectAttachments()
  {
    return $this->serviceProjectAttachments;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListServiceProjectAttachmentsResponse::class, 'Google_Service_AppHub_ListServiceProjectAttachmentsResponse');
