<?php


namespace Google\Service\DriveActivity;

class Target extends \Google\Model
{
  protected $driveType = Drive::class;
  protected $driveDataType = '';
  protected $driveItemType = DriveItem::class;
  protected $driveItemDataType = '';
  protected $fileCommentType = FileComment::class;
  protected $fileCommentDataType = '';
  protected $teamDriveType = TeamDrive::class;
  protected $teamDriveDataType = '';

  
  public function setDrive(Drive $drive)
  {
    $this->drive = $drive;
  }
  
  public function getDrive()
  {
    return $this->drive;
  }
  
  public function setDriveItem(DriveItem $driveItem)
  {
    $this->driveItem = $driveItem;
  }
  
  public function getDriveItem()
  {
    return $this->driveItem;
  }
  
  public function setFileComment(FileComment $fileComment)
  {
    $this->fileComment = $fileComment;
  }
  
  public function getFileComment()
  {
    return $this->fileComment;
  }
  
  public function setTeamDrive(TeamDrive $teamDrive)
  {
    $this->teamDrive = $teamDrive;
  }
  
  public function getTeamDrive()
  {
    return $this->teamDrive;
  }
}


class_alias(Target::class, 'Google_Service_DriveActivity_Target');
