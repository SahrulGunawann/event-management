<?php


namespace Google\Service\Classroom;

class AddOnContext extends \Google\Model
{
  
  public $courseId;
  
  public $itemId;
  
  public $postId;
  protected $studentContextType = StudentContext::class;
  protected $studentContextDataType = '';
  
  public $supportsStudentWork;
  protected $teacherContextType = TeacherContext::class;
  protected $teacherContextDataType = '';

  
  public function setCourseId($courseId)
  {
    $this->courseId = $courseId;
  }
  
  public function getCourseId()
  {
    return $this->courseId;
  }
  
  public function setItemId($itemId)
  {
    $this->itemId = $itemId;
  }
  
  public function getItemId()
  {
    return $this->itemId;
  }
  
  public function setPostId($postId)
  {
    $this->postId = $postId;
  }
  
  public function getPostId()
  {
    return $this->postId;
  }
  
  public function setStudentContext(StudentContext $studentContext)
  {
    $this->studentContext = $studentContext;
  }
  
  public function getStudentContext()
  {
    return $this->studentContext;
  }
  
  public function setSupportsStudentWork($supportsStudentWork)
  {
    $this->supportsStudentWork = $supportsStudentWork;
  }
  
  public function getSupportsStudentWork()
  {
    return $this->supportsStudentWork;
  }
  
  public function setTeacherContext(TeacherContext $teacherContext)
  {
    $this->teacherContext = $teacherContext;
  }
  
  public function getTeacherContext()
  {
    return $this->teacherContext;
  }
}


class_alias(AddOnContext::class, 'Google_Service_Classroom_AddOnContext');
