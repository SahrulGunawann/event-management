<?php


namespace Google\Service\YouTube;

class LiveChatPollDetails extends \Google\Model
{
  public const STATUS_unknown = 'unknown';
  public const STATUS_active = 'active';
  public const STATUS_closed = 'closed';
  protected $metadataType = LiveChatPollDetailsPollMetadata::class;
  protected $metadataDataType = '';
  
  public $status;

  
  public function setMetadata(LiveChatPollDetailsPollMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(LiveChatPollDetails::class, 'Google_Service_YouTube_LiveChatPollDetails');
