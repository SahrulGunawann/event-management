<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedTasksAnnotationDataTaskProperties extends \Google\Model
{
  protected $assigneeType = UserId::class;
  protected $assigneeDataType = '';
  
  public $completed;
  
  public $deleted;
  
  public $description;
  protected $startDateType = Date::class;
  protected $startDateDataType = '';
  
  public $startTime;
  
  public $title;

  
  public function setAssignee(UserId $assignee)
  {
    $this->assignee = $assignee;
  }
  
  public function getAssignee()
  {
    return $this->assignee;
  }
  
  public function setCompleted($completed)
  {
    $this->completed = $completed;
  }
  
  public function getCompleted()
  {
    return $this->completed;
  }
  
  public function setDeleted($deleted)
  {
    $this->deleted = $deleted;
  }
  
  public function getDeleted()
  {
    return $this->deleted;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setStartDate(Date $startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(AppsDynamiteSharedTasksAnnotationDataTaskProperties::class, 'Google_Service_CloudSearch_AppsDynamiteSharedTasksAnnotationDataTaskProperties');
