<?php


namespace Google\Service\Classroom;

class CourseRosterChangesInfo extends \Google\Model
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


class_alias(CourseRosterChangesInfo::class, 'Google_Service_Classroom_CourseRosterChangesInfo');
