<?php


namespace Google\Service\Classroom;

class Student extends \Google\Model
{
  
  public $courseId;
  protected $profileType = UserProfile::class;
  protected $profileDataType = '';
  protected $studentWorkFolderType = DriveFolder::class;
  protected $studentWorkFolderDataType = '';
  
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
  
  public function setStudentWorkFolder(DriveFolder $studentWorkFolder)
  {
    $this->studentWorkFolder = $studentWorkFolder;
  }
  
  public function getStudentWorkFolder()
  {
    return $this->studentWorkFolder;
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


class_alias(Student::class, 'Google_Service_Classroom_Student');
