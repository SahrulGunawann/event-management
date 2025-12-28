<?php


namespace Google\Service\DriveActivity;

class TargetReference extends \Google\Model
{
  protected $driveType = DriveReference::class;
  protected $driveDataType = '';
  protected $driveItemType = DriveItemReference::class;
  protected $driveItemDataType = '';
  protected $teamDriveType = TeamDriveReference::class;
  protected $teamDriveDataType = '';

  
  public function setDrive(DriveReference $drive)
  {
    $this->drive = $drive;
  }
  
  public function getDrive()
  {
    return $this->drive;
  }
  
  public function setDriveItem(DriveItemReference $driveItem)
  {
    $this->driveItem = $driveItem;
  }
  
  public function getDriveItem()
  {
    return $this->driveItem;
  }
  
  public function setTeamDrive(TeamDriveReference $teamDrive)
  {
    $this->teamDrive = $teamDrive;
  }
  
  public function getTeamDrive()
  {
    return $this->teamDrive;
  }
}


class_alias(TargetReference::class, 'Google_Service_DriveActivity_TargetReference');
