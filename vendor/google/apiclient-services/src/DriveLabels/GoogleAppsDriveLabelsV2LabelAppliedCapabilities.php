<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2LabelAppliedCapabilities extends \Google\Model
{
  
  public $canApply;
  
  public $canRead;
  
  public $canRemove;

  
  public function setCanApply($canApply)
  {
    $this->canApply = $canApply;
  }
  
  public function getCanApply()
  {
    return $this->canApply;
  }
  
  public function setCanRead($canRead)
  {
    $this->canRead = $canRead;
  }
  
  public function getCanRead()
  {
    return $this->canRead;
  }
  
  public function setCanRemove($canRemove)
  {
    $this->canRemove = $canRemove;
  }
  
  public function getCanRemove()
  {
    return $this->canRemove;
  }
}


class_alias(GoogleAppsDriveLabelsV2LabelAppliedCapabilities::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2LabelAppliedCapabilities');
