<?php


namespace Google\Service\Classroom;

class ModifyAnnouncementAssigneesRequest extends \Google\Model
{
  
  public const ASSIGNEE_MODE_ASSIGNEE_MODE_UNSPECIFIED = 'ASSIGNEE_MODE_UNSPECIFIED';
  
  public const ASSIGNEE_MODE_ALL_STUDENTS = 'ALL_STUDENTS';
  
  public const ASSIGNEE_MODE_INDIVIDUAL_STUDENTS = 'INDIVIDUAL_STUDENTS';
  
  public $assigneeMode;
  protected $modifyIndividualStudentsOptionsType = ModifyIndividualStudentsOptions::class;
  protected $modifyIndividualStudentsOptionsDataType = '';

  
  public function setAssigneeMode($assigneeMode)
  {
    $this->assigneeMode = $assigneeMode;
  }
  
  public function getAssigneeMode()
  {
    return $this->assigneeMode;
  }
  
  public function setModifyIndividualStudentsOptions(ModifyIndividualStudentsOptions $modifyIndividualStudentsOptions)
  {
    $this->modifyIndividualStudentsOptions = $modifyIndividualStudentsOptions;
  }
  
  public function getModifyIndividualStudentsOptions()
  {
    return $this->modifyIndividualStudentsOptions;
  }
}


class_alias(ModifyAnnouncementAssigneesRequest::class, 'Google_Service_Classroom_ModifyAnnouncementAssigneesRequest');
