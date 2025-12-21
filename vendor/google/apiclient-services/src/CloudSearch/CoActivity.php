<?php


namespace Google\Service\CloudSearch;

class CoActivity extends \Google\Model
{
  
  public $activityTitle;
  
  public $addOnId;
  protected $addOnStartingStateType = AddOnStartingState::class;
  protected $addOnStartingStateDataType = '';
  
  public $coActivityApp;
  
  public $initiatorDeviceId;
  
  public $presentationDeviceId;
  
  public $projectNumber;

  
  public function setActivityTitle($activityTitle)
  {
    $this->activityTitle = $activityTitle;
  }
  
  public function getActivityTitle()
  {
    return $this->activityTitle;
  }
  
  public function setAddOnId($addOnId)
  {
    $this->addOnId = $addOnId;
  }
  
  public function getAddOnId()
  {
    return $this->addOnId;
  }
  
  public function setAddOnStartingState(AddOnStartingState $addOnStartingState)
  {
    $this->addOnStartingState = $addOnStartingState;
  }
  
  public function getAddOnStartingState()
  {
    return $this->addOnStartingState;
  }
  
  public function setCoActivityApp($coActivityApp)
  {
    $this->coActivityApp = $coActivityApp;
  }
  
  public function getCoActivityApp()
  {
    return $this->coActivityApp;
  }
  
  public function setInitiatorDeviceId($initiatorDeviceId)
  {
    $this->initiatorDeviceId = $initiatorDeviceId;
  }
  
  public function getInitiatorDeviceId()
  {
    return $this->initiatorDeviceId;
  }
  
  public function setPresentationDeviceId($presentationDeviceId)
  {
    $this->presentationDeviceId = $presentationDeviceId;
  }
  
  public function getPresentationDeviceId()
  {
    return $this->presentationDeviceId;
  }
  
  public function setProjectNumber($projectNumber)
  {
    $this->projectNumber = $projectNumber;
  }
  
  public function getProjectNumber()
  {
    return $this->projectNumber;
  }
}


class_alias(CoActivity::class, 'Google_Service_CloudSearch_CoActivity');
