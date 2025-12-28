<?php


namespace Google\Service\Classroom;

class Teacher extends \Google\Model
{
  
  public $courseId;
  protected $profileType = UserProfile::class;
  protected $profileDataType = '';
  
  public $userId;

  
  public function setCourseId($courseId)
  {
    $this->courseId = $courseId;
  }
  
  public function getCourseId()
  {
    return $this->courseId;
  }
  
  public function setProfile(UserProfile $profile)
  {
    $this->profile = $profile;
  }
  
  public function getProfile()
  {
    return $this->profile;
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


class_alias(Teacher::class, 'Google_Service_Classroom_Teacher');
