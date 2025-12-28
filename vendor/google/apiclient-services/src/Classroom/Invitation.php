<?php


namespace Google\Service\Classroom;

class Invitation extends \Google\Model
{
  
  public const ROLE_COURSE_ROLE_UNSPECIFIED = 'COURSE_ROLE_UNSPECIFIED';
  
  public const ROLE_STUDENT = 'STUDENT';
  
  public const ROLE_TEACHER = 'TEACHER';
  
  public const ROLE_OWNER = 'OWNER';
  
  public $courseId;
  
  public $id;
  
  public $role;
  
  public $userId;

  
  public function setCourseId($courseId)
  {
    $this->courseId = $courseId;
  }
  
  public function getCourseId()
  {
    return $this->courseId;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(Invitation::class, 'Google_Service_Classroom_Invitation');
