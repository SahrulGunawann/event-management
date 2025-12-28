<?php


namespace Google\Service\Drive;

class Change extends \Google\Model
{
  
  public $changeType;
  protected $driveType = Drive::class;
  protected $driveDataType = '';
  
  public $driveId;
  protected $fileType = DriveFile::class;
  protected $fileDataType = '';
  
  public $fileId;
  
  public $kind;
  
  public $removed;
  protected $teamDriveType = TeamDrive::class;
  protected $teamDriveDataType = '';
  
  public $teamDriveId;
  
  public $time;
  
  public $type;

  
  public function setChangeType($changeType)
  {
    $this->changeType = $changeType;
  }
  
  public function getChangeType()
  {
    return $this->changeType;
  }
  
  public function setDrive(Drive $drive)
  {
    $this->drive = $drive;
  }
  
  public function getDrive()
  {
    return $this->drive;
  }
  
  public function setDriveId($driveId)
  {
    $this->driveId = $driveId;
  }
  
  public function getDriveId()
  {
    return $this->driveId;
  }
  
  public function setFile(DriveFile $file)
  {
    $this->file = $file;
  }
  
  public function getFile()
  {
    return $this->file;
  }
  
  public function setFileId($fileId)
  {
    $this->fileId = $fileId;
  }
  
  public function getFileId()
  {
    return $this->fileId;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setRemoved($removed)
  {
    $this->removed = $removed;
  }
  
  public function getRemoved()
  {
    return $this->removed;
  }
  
  public function setTeamDrive(TeamDrive $teamDrive)
  {
    $this->teamDrive = $teamDrive;
  }
  
  public function getTeamDrive()
  {
    return $this->teamDrive;
  }
  
  public function setTeamDriveId($teamDriveId)
  {
    $this->teamDriveId = $teamDriveId;
  }
  
  public function getTeamDriveId()
  {
    return $this->teamDriveId;
  }
  
  public function setTime($time)
  {
    $this->time = $time;
  }
  
  public function getTime()
  {
    return $this->time;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Change::class, 'Google_Service_Drive_Change');
