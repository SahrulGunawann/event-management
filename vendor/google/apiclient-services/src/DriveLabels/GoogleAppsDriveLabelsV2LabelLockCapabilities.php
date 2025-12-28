<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2LabelLockCapabilities extends \Google\Model
{
  
  public $canViewPolicy;

  
  public function setCanViewPolicy($canViewPolicy)
  {
    $this->canViewPolicy = $canViewPolicy;
  }
  
  public function getCanViewPolicy()
  {
    return $this->canViewPolicy;
  }
}


class_alias(GoogleAppsDriveLabelsV2LabelLockCapabilities::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2LabelLockCapabilities');
