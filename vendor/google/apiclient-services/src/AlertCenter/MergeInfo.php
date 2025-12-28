<?php


namespace Google\Service\AlertCenter;

class MergeInfo extends \Google\Model
{
  
  public $newAlertId;
  
  public $newIncidentTrackingId;

  
  public function setNewAlertId($newAlertId)
  {
    $this->newAlertId = $newAlertId;
  }
  
  public function getNewAlertId()
  {
    return $this->newAlertId;
  }
  
  public function setNewIncidentTrackingId($newIncidentTrackingId)
  {
    $this->newIncidentTrackingId = $newIncidentTrackingId;
  }
  
  public function getNewIncidentTrackingId()
  {
    return $this->newIncidentTrackingId;
  }
}


class_alias(MergeInfo::class, 'Google_Service_AlertCenter_MergeInfo');
