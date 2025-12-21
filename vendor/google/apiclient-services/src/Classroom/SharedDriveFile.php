<?php


namespace Google\Service\Classroom;

class SharedDriveFile extends \Google\Model
{
  
  public const SHARE_MODE_UNKNOWN_SHARE_MODE = 'UNKNOWN_SHARE_MODE';
  
  public const SHARE_MODE_VIEW = 'VIEW';
  
  public const SHARE_MODE_EDIT = 'EDIT';
  
  public const SHARE_MODE_STUDENT_COPY = 'STUDENT_COPY';
  protected $driveFileType = DriveFile::class;
  protected $driveFileDataType = '';
  
  public $shareMode;

  
  public function setDriveFile(DriveFile $driveFile)
  {
    $this->driveFile = $driveFile;
  }
  
  public function getDriveFile()
  {
    return $this->driveFile;
  }
  
  public function setShareMode($shareMode)
  {
    $this->shareMode = $shareMode;
  }
  
  public function getShareMode()
  {
    return $this->shareMode;
  }
}


class_alias(SharedDriveFile::class, 'Google_Service_Classroom_SharedDriveFile');
