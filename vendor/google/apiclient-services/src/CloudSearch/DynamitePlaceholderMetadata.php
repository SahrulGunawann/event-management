<?php


namespace Google\Service\CloudSearch;

class DynamitePlaceholderMetadata extends \Google\Model
{
  protected $attachmentMetadataType = AttachmentMetadata::class;
  protected $attachmentMetadataDataType = '';
  protected $botMessageMetadataType = BotMessageMetadata::class;
  protected $botMessageMetadataDataType = '';
  protected $calendarEventMetadataType = CalendarEventMetadata::class;
  protected $calendarEventMetadataDataType = '';
  protected $deleteMetadataType = DeleteMetadata::class;
  protected $deleteMetadataDataType = '';
  protected $editMetadataType = EditMetadata::class;
  protected $editMetadataDataType = '';
  
  public $spaceUrl;
  protected $tasksMetadataType = TasksMetadata::class;
  protected $tasksMetadataDataType = '';
  protected $videoCallMetadataType = VideoCallMetadata::class;
  protected $videoCallMetadataDataType = '';

  
  public function setAttachmentMetadata(AttachmentMetadata $attachmentMetadata)
  {
    $this->attachmentMetadata = $attachmentMetadata;
  }
  
  public function getAttachmentMetadata()
  {
    return $this->attachmentMetadata;
  }
  
  public function setBotMessageMetadata(BotMessageMetadata $botMessageMetadata)
  {
    $this->botMessageMetadata = $botMessageMetadata;
  }
  
  public function getBotMessageMetadata()
  {
    return $this->botMessageMetadata;
  }
  
  public function setCalendarEventMetadata(CalendarEventMetadata $calendarEventMetadata)
  {
    $this->calendarEventMetadata = $calendarEventMetadata;
  }
  
  public function getCalendarEventMetadata()
  {
    return $this->calendarEventMetadata;
  }
  
  public function setDeleteMetadata(DeleteMetadata $deleteMetadata)
  {
    $this->deleteMetadata = $deleteMetadata;
  }
  
  public function getDeleteMetadata()
  {
    return $this->deleteMetadata;
  }
  
  public function setEditMetadata(EditMetadata $editMetadata)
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
  
  public function setTasksMetadata(TasksMetadata $tasksMetadata)
  {
    $this->tasksMetadata = $tasksMetadata;
  }
  
  public function getTasksMetadata()
  {
    return $this->tasksMetadata;
  }
  
  public function setVideoCallMetadata(VideoCallMetadata $videoCallMetadata)
  {
    $this->videoCallMetadata = $videoCallMetadata;
  }
  
  public function getVideoCallMetadata()
  {
    return $this->videoCallMetadata;
  }
}


class_alias(DynamitePlaceholderMetadata::class, 'Google_Service_CloudSearch_DynamitePlaceholderMetadata');
