<?php


namespace Google\Service\Classroom;

class CourseWorkChangesInfo extends \Google\Model
{
  
  public $courseId;

  
  public function setCourseId($courseId)
  {
    $this->courseId = $courseId;
  }
  
  public function getCourseId()
  {
    return $this->courseId;
  }
}


class_alias(CourseWorkChangesInfo::class, 'Google_Service_Classroom_CourseWorkChangesInfo');
