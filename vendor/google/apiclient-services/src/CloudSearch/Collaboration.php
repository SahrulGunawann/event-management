<?php


namespace Google\Service\CloudSearch;

class Collaboration extends \Google\Model
{
  
  public $attachmentId;
  protected $initiatorType = UserDisplayInfo::class;
  protected $initiatorDataType = '';
  
  public $uri;

  
  public function setAttachmentId($attachmentId)
  {
    $this->attachmentId = $attachmentId;
  }
  
  public function getAttachmentId()
  {
    return $this->attachmentId;
  }
  
  public function setInitiator(UserDisplayInfo $initiator)
  {
    $this->initiator = $initiator;
  }
  
  public function getInitiator()
  {
    return $this->initiator;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(Collaboration::class, 'Google_Service_CloudSearch_Collaboration');
