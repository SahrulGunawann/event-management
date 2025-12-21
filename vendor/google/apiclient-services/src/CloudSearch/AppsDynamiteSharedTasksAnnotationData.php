<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedTasksAnnotationData extends \Google\Model
{
  protected $assigneeChangeType = AppsDynamiteSharedTasksAnnotationDataAssigneeChange::class;
  protected $assigneeChangeDataType = '';
  protected $completionChangeType = AppsDynamiteSharedTasksAnnotationDataCompletionChange::class;
  protected $completionChangeDataType = '';
  protected $creationType = AppsDynamiteSharedTasksAnnotationDataCreation::class;
  protected $creationDataType = '';
  protected $deletionChangeType = AppsDynamiteSharedTasksAnnotationDataDeletionChange::class;
  protected $deletionChangeDataType = '';
  
  public $taskId;
  protected $taskPropertiesType = AppsDynamiteSharedTasksAnnotationDataTaskProperties::class;
  protected $taskPropertiesDataType = '';
  protected $userDefinedMessageType = AppsDynamiteSharedTasksAnnotationDataUserDefinedMessage::class;
  protected $userDefinedMessageDataType = '';

  
  public function setAssigneeChange(AppsDynamiteSharedTasksAnnotationDataAssigneeChange $assigneeChange)
  {
    $this->assigneeChange = $assigneeChange;
  }
  
  public function getAssigneeChange()
  {
    return $this->assigneeChange;
  }
  
  public function setCompletionChange(AppsDynamiteSharedTasksAnnotationDataCompletionChange $completionChange)
  {
    $this->completionChange = $completionChange;
  }
  
  public function getCompletionChange()
  {
    return $this->completionChange;
  }
  
  public function setCreation(AppsDynamiteSharedTasksAnnotationDataCreation $creation)
  {
    $this->creation = $creation;
  }
  
  public function getCreation()
  {
    return $this->creation;
  }
  
  public function setDeletionChange(AppsDynamiteSharedTasksAnnotationDataDeletionChange $deletionChange)
  {
    $this->deletionChange = $deletionChange;
  }
  
  public function getDeletionChange()
  {
    return $this->deletionChange;
  }
  
  public function setTaskId($taskId)
  {
    $this->taskId = $taskId;
  }
  
  public function getTaskId()
  {
    return $this->taskId;
  }
  
  public function setTaskProperties(AppsDynamiteSharedTasksAnnotationDataTaskProperties $taskProperties)
  {
    $this->taskProperties = $taskProperties;
  }
  
  public function getTaskProperties()
  {
    return $this->taskProperties;
  }
  
  public function setUserDefinedMessage(AppsDynamiteSharedTasksAnnotationDataUserDefinedMessage $userDefinedMessage)
  {
    $this->userDefinedMessage = $userDefinedMessage;
  }
  
  public function getUserDefinedMessage()
  {
    return $this->userDefinedMessage;
  }
}


class_alias(AppsDynamiteSharedTasksAnnotationData::class, 'Google_Service_CloudSearch_AppsDynamiteSharedTasksAnnotationData');
