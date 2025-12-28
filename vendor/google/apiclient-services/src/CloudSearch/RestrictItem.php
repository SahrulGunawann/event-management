<?php


namespace Google\Service\CloudSearch;

class RestrictItem extends \Google\Model
{
  protected $driveFollowUpRestrictType = DriveFollowUpRestrict::class;
  protected $driveFollowUpRestrictDataType = '';
  protected $driveLocationRestrictType = DriveLocationRestrict::class;
  protected $driveLocationRestrictDataType = '';
  protected $driveMimeTypeRestrictType = DriveMimeTypeRestrict::class;
  protected $driveMimeTypeRestrictDataType = '';
  protected $driveTimeSpanRestrictType = DriveTimeSpanRestrict::class;
  protected $driveTimeSpanRestrictDataType = '';
  
  public $searchOperator;

  
  public function setDriveFollowUpRestrict(DriveFollowUpRestrict $driveFollowUpRestrict)
  {
    $this->driveFollowUpRestrict = $driveFollowUpRestrict;
  }
  
  public function getDriveFollowUpRestrict()
  {
    return $this->driveFollowUpRestrict;
  }
  
  public function setDriveLocationRestrict(DriveLocationRestrict $driveLocationRestrict)
  {
    $this->driveLocationRestrict = $driveLocationRestrict;
  }
  
  public function getDriveLocationRestrict()
  {
    return $this->driveLocationRestrict;
  }
  
  public function setDriveMimeTypeRestrict(DriveMimeTypeRestrict $driveMimeTypeRestrict)
  {
    $this->driveMimeTypeRestrict = $driveMimeTypeRestrict;
  }
  
  public function getDriveMimeTypeRestrict()
  {
    return $this->driveMimeTypeRestrict;
  }
  
  public function setDriveTimeSpanRestrict(DriveTimeSpanRestrict $driveTimeSpanRestrict)
  {
    $this->driveTimeSpanRestrict = $driveTimeSpanRestrict;
  }
  
  public function getDriveTimeSpanRestrict()
  {
    return $this->driveTimeSpanRestrict;
  }
  
  public function setSearchOperator($searchOperator)
  {
    $this->searchOperator = $searchOperator;
  }
  
  public function getSearchOperator()
  {
    return $this->searchOperator;
  }
}


class_alias(RestrictItem::class, 'Google_Service_CloudSearch_RestrictItem');
