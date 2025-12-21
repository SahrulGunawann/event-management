<?php


namespace Google\Service\Clouderrorreporting;

class ErrorGroup extends \Google\Collection
{
  
  public const RESOLUTION_STATUS_RESOLUTION_STATUS_UNSPECIFIED = 'RESOLUTION_STATUS_UNSPECIFIED';
  
  public const RESOLUTION_STATUS_OPEN = 'OPEN';
  
  public const RESOLUTION_STATUS_ACKNOWLEDGED = 'ACKNOWLEDGED';
  
  public const RESOLUTION_STATUS_RESOLVED = 'RESOLVED';
  
  public const RESOLUTION_STATUS_MUTED = 'MUTED';
  protected $collection_key = 'trackingIssues';
  
  public $groupId;
  
  public $name;
  
  public $resolutionStatus;
  protected $trackingIssuesType = TrackingIssue::class;
  protected $trackingIssuesDataType = 'array';

  
  public function setGroupId($groupId)
  {
    $this->groupId = $groupId;
  }
  
  public function getGroupId()
  {
    return $this->groupId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResolutionStatus($resolutionStatus)
  {
    $this->resolutionStatus = $resolutionStatus;
  }
  
  public function getResolutionStatus()
  {
    return $this->resolutionStatus;
  }
  
  public function setTrackingIssues($trackingIssues)
  {
    $this->trackingIssues = $trackingIssues;
  }
  
  public function getTrackingIssues()
  {
    return $this->trackingIssues;
  }
}


class_alias(ErrorGroup::class, 'Google_Service_Clouderrorreporting_ErrorGroup');
