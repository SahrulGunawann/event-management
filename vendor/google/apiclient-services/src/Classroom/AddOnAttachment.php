<?php


namespace Google\Service\Classroom;

class AddOnAttachment extends \Google\Collection
{
  protected $collection_key = 'copyHistory';
  protected $copyHistoryType = CopyHistory::class;
  protected $copyHistoryDataType = 'array';
  
  public $courseId;
  protected $dueDateType = Date::class;
  protected $dueDateDataType = '';
  protected $dueTimeType = TimeOfDay::class;
  protected $dueTimeDataType = '';
  
  public $id;
  
  public $itemId;
  
  public $maxPoints;
  
  public $postId;
  protected $studentViewUriType = EmbedUri::class;
  protected $studentViewUriDataType = '';
  protected $studentWorkReviewUriType = EmbedUri::class;
  protected $studentWorkReviewUriDataType = '';
  protected $teacherViewUriType = EmbedUri::class;
  protected $teacherViewUriDataType = '';
  
  public $title;

  
  public function setCopyHistory($copyHistory)
  {
    $this->copyHistory = $copyHistory;
  }
  
  public function getCopyHistory()
  {
    return $this->copyHistory;
  }
  
  public function setCourseId($courseId)
  {
    $this->courseId = $courseId;
  }
  
  public function getCourseId()
  {
    return $this->courseId;
  }
  
  public function setDueDate(Date $dueDate)
  {
    $this->dueDate = $dueDate;
  }
  
  public function getDueDate()
  {
    return $this->dueDate;
  }
  
  public function setDueTime(TimeOfDay $dueTime)
  {
    $this->dueTime = $dueTime;
  }
  
  public function getDueTime()
  {
    return $this->dueTime;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setItemId($itemId)
  {
    $this->itemId = $itemId;
  }
  
  public function getItemId()
  {
    return $this->itemId;
  }
  public function setMaxPoints($maxPoints)
  {
    $this->maxPoints = $maxPoints;
  }
  public function getMaxPoints()
  {
    return $this->maxPoints;
  }
  
  public function setPostId($postId)
  {
    $this->postId = $postId;
  }
  
  public function getPostId()
  {
    return $this->postId;
  }
  
  public function setStudentViewUri(EmbedUri $studentViewUri)
  {
    $this->studentViewUri = $studentViewUri;
  }
  
  public function getStudentViewUri()
  {
    return $this->studentViewUri;
  }
  
  public function setStudentWorkReviewUri(EmbedUri $studentWorkReviewUri)
  {
    $this->studentWorkReviewUri = $studentWorkReviewUri;
  }
  
  public function getStudentWorkReviewUri()
  {
    return $this->studentWorkReviewUri;
  }
  
  public function setTeacherViewUri(EmbedUri $teacherViewUri)
  {
    $this->teacherViewUri = $teacherViewUri;
  }
  
  public function getTeacherViewUri()
  {
    return $this->teacherViewUri;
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


class_alias(AddOnAttachment::class, 'Google_Service_Classroom_AddOnAttachment');
