<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedTasksAnnotationDataAssigneeChange extends \Google\Model
{
  protected $oldAssigneeType = UserId::class;
  protected $oldAssigneeDataType = '';

  
  public function setOldAssignee(UserId $oldAssignee)
  {
    $this->oldAssignee = $oldAssignee;
  }
  
  public function getOldAssignee()
  {
    return $this->oldAssignee;
  }
}


class_alias(AppsDynamiteSharedTasksAnnotationDataAssigneeChange::class, 'Google_Service_CloudSearch_AppsDynamiteSharedTasksAnnotationDataAssigneeChange');
