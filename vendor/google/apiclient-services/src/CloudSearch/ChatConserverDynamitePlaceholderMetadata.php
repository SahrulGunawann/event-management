<?php


namespace Google\Service\CloudSearch;

class ChatConserverDynamitePlaceholderMetadata extends \Google\Model
{
  protected $attachmentMetadataType = ChatConserverDynamitePlaceholderMetadataAttachmentMetadata::class;
  protected $attachmentMetadataDataType = '';
  protected $botMessageMetadataType = ChatConserverDynamitePlaceholderMetadataBotMessageMetadata::class;
  protected $botMessageMetadataDataType = '';
  protected $calendarEventMetadataType = ChatConserverDynamitePlaceholderMetadataCalendarEventMetadata::class;
  protected $calendarEventMetadataDataType = '';
  protected $deleteMetadataType = ChatConserverDynamitePlaceholderMetadataDeleteMetadata::class;
  protected $deleteMetadataDataType = '';
  protected $editMetadataType = ChatConserverDynamitePlaceholderMetadataEditMetadata::class;
  protected $editMetadataDataType = '';
  
  public $spaceUrl;
  protected $tasksMetadataType = ChatConserverDynamitePlaceholderMetadataTasksMetadata::class;
  protected $tasksMetadataDataType = '';
  protected $videoCallMetadataType = ChatConserverDynamitePlaceholderMetadataVideoCallMetadata::class;
  protected $videoCallMetadataDataType = '';

  
  public function setAttachmentMetadata(ChatConserverDynamitePlaceholderMetadataAttachmentMetadata $attachmentMetadata)
  {
    $this->attachmentMetadata = $attachmentMetadata;
  }
  
  public function getAttachmentMetadata()
  {
    return $this->attachmentMetadata;
  }
  
  public function setBotMessageMetadata(ChatConserverDynamitePlaceholderMetadataBotMessageMetadata $botMessageMetadata)
  {
    $this->botMessageMetadata = $botMessageMetadata;
  }
  
  public function getBotMessageMetadata()
  {
    return $this->botMessageMetadata;
  }
  
  public function setCalendarEventMetadata(ChatConserverDynamitePlaceholderMetadataCalendarEventMetadata $calendarEventMetadata)
  {
    $this->calendarEventMetadata = $calendarEventMetadata;
  }
  
  public function getCalendarEventMetadata()
  {
    return $this->calendarEventMetadata;
  }
  
  public function setDeleteMetadata(ChatConserverDynamitePlaceholderMetadataDeleteMetadata $deleteMetadata)
  {
    $this->deleteMetadata = $deleteMetadata;
  }
  
  public function getDeleteMetadata()
  {
    return $this->deleteMetadata;
  }
  
  public function setEditMetadata(ChatConserverDynamitePlaceholderMetadataEditMetadata $editMetadata)
  {
    $this->editMetadata = $editMetadata;
  }
  
  public function getEditMetadata()
  {
    return $this->editMetadata;
  }
  
  public function setSpaceUrl($spaceUrl)
  {
    $this->spaceUrl = $spaceUrl;
  }
  
  public function getSpaceUrl()
  {
    return $this->spaceUrl;
  }
  
  public function setTasksMetadata(ChatConserverDynamitePlaceholderMetadataTasksMetadata $tasksMetadata)
  {
    $this->tasksMetadata = $tasksMetadata;
  }
  
  public function getTasksMetadata()
  {
    return $this->tasksMetadata;
  }
  
  public function setVideoCallMetadata(ChatConserverDynamitePlaceholderMetadataVideoCallMetadata $videoCallMetadata)
  {
    $this->videoCallMetadata = $videoCallMetadata;
  }
  
  public function getVideoCallMetadata()
  {
    return $this->videoCallMetadata;
  }
}


class_alias(ChatConserverDynamitePlaceholderMetadata::class, 'Google_Service_CloudSearch_ChatConserverDynamitePlaceholderMetadata');
