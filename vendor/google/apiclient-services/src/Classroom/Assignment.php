<?php


namespace Google\Service\Classroom;

class Assignment extends \Google\Model
{
  protected $studentWorkFolderType = DriveFolder::class;
  protected $studentWorkFolderDataType = '';

  
  public function setStudentWorkFolder(DriveFolder $studentWorkFolder)
  {
    $this->studentWorkFolder = $studentWorkFolder;
  }
  
  public function getStudentWorkFolder()
  {
    return $this->studentWorkFolder;
  }
}


class_alias(Assignment::class, 'Google_Service_Classroom_Assignment');
