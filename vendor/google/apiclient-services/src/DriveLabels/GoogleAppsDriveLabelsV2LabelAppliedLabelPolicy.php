<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2LabelAppliedLabelPolicy extends \Google\Model
{
  
  public const COPY_MODE_COPY_MODE_UNSPECIFIED = 'COPY_MODE_UNSPECIFIED';
  
  public const COPY_MODE_DO_NOT_COPY = 'DO_NOT_COPY';
  
  public const COPY_MODE_ALWAYS_COPY = 'ALWAYS_COPY';
  
  public const COPY_MODE_COPY_APPLIABLE = 'COPY_APPLIABLE';
  
  public $copyMode;

  
  public function setCopyMode($copyMode)
  {
    $this->copyMode = $copyMode;
  }
  
  public function getCopyMode()
  {
    return $this->copyMode;
  }
}


class_alias(GoogleAppsDriveLabelsV2LabelAppliedLabelPolicy::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2LabelAppliedLabelPolicy');
