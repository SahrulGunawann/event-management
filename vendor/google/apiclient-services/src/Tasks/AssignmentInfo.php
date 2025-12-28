<?php


namespace Google\Service\Tasks;

class AssignmentInfo extends \Google\Model
{
  
  public const SURFACE_TYPE_CONTEXT_TYPE_UNSPECIFIED = 'CONTEXT_TYPE_UNSPECIFIED';
  
  public const SURFACE_TYPE_GMAIL = 'GMAIL';
  
  public const SURFACE_TYPE_DOCUMENT = 'DOCUMENT';
  
  public const SURFACE_TYPE_SPACE = 'SPACE';
  protected $driveResourceInfoType = DriveResourceInfo::class;
  protected $driveResourceInfoDataType = '';
  
  public $linkToTask;
  protected $spaceInfoType = SpaceInfo::class;
  protected $spaceInfoDataType = '';
  
  public $surfaceType;

  
  public function setDriveResourceInfo(DriveResourceInfo $driveResourceInfo)
  {
    $this->driveResourceInfo = $driveResourceInfo;
  }
  
  public function getDriveResourceInfo()
  {
    return $this->driveResourceInfo;
  }
  
  public function setLinkToTask($linkToTask)
  {
    $this->linkToTask = $linkToTask;
  }
  
  public function getLinkToTask()
  {
    return $this->linkToTask;
  }
  
  public function setSpaceInfo(SpaceInfo $spaceInfo)
  {
    $this->spaceInfo = $spaceInfo;
  }
  
  public function getSpaceInfo()
  {
    return $this->spaceInfo;
  }
  
  public function setSurfaceType($surfaceType)
  {
    $this->surfaceType = $surfaceType;
  }
  
  public function getSurfaceType()
  {
    return $this->surfaceType;
  }
}


class_alias(AssignmentInfo::class, 'Google_Service_Tasks_AssignmentInfo');
