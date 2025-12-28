<?php


namespace Google\Service\CloudSearch;

class ChatConserverMessageContent extends \Google\Collection
{
  protected $collection_key = 'segment';
  protected $attachmentType = SocialCommonAttachmentAttachment::class;
  protected $attachmentDataType = 'array';
  protected $segmentType = Segment::class;
  protected $segmentDataType = 'array';

  
  public function setAttachment($attachment)
  {
    $this->attachment = $attachment;
  }
  
  public function getAttachment()
  {
    return $this->attachment;
  }
  
  public function setSegment($segment)
  {
    $this->segment = $segment;
  }
  
  public function getSegment()
  {
    return $this->segment;
  }
}


class_alias(ChatConserverMessageContent::class, 'Google_Service_CloudSearch_ChatConserverMessageContent');
