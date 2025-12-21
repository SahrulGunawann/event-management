<?php


namespace Google\Service\AlertCenter;

class ResourceInfo extends \Google\Model
{
  
  public $chatAttachmentId;
  
  public $chatMessageId;
  
  public $deviceId;
  
  public $documentId;
  
  public $messageId;
  
  public $resourceTitle;

  
  public function setChatAttachmentId($chatAttachmentId)
  {
    $this->chatAttachmentId = $chatAttachmentId;
  }
  
  public function getChatAttachmentId()
  {
    return $this->chatAttachmentId;
  }
  
  public function setChatMessageId($chatMessageId)
  {
    $this->chatMessageId = $chatMessageId;
  }
  
  public function getChatMessageId()
  {
    return $this->chatMessageId;
  }
  
  public function setDeviceId($deviceId)
  {
    $this->deviceId = $deviceId;
  }
  
  public function getDeviceId()
  {
    return $this->deviceId;
  }
  
  public function setDocumentId($documentId)
  {
    $this->documentId = $documentId;
  }
  
  public function getDocumentId()
  {
    return $this->documentId;
  }
  
  public function setMessageId($messageId)
  {
    $this->messageId = $messageId;
  }
  
  public function getMessageId()
  {
    return $this->messageId;
  }
  
  public function setResourceTitle($resourceTitle)
  {
    $this->resourceTitle = $resourceTitle;
  }
  
  public function getResourceTitle()
  {
    return $this->resourceTitle;
  }
}


class_alias(ResourceInfo::class, 'Google_Service_AlertCenter_ResourceInfo');
