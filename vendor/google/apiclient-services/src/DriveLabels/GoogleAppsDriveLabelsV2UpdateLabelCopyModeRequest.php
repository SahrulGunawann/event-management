<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2UpdateLabelCopyModeRequest extends \Google\Model
{
  
  public const COPY_MODE_COPY_MODE_UNSPECIFIED = 'COPY_MODE_UNSPECIFIED';
  
  public const COPY_MODE_DO_NOT_COPY = 'DO_NOT_COPY';
  
  public const COPY_MODE_ALWAYS_COPY = 'ALWAYS_COPY';
  
  public const COPY_MODE_COPY_APPLIABLE = 'COPY_APPLIABLE';
  
  public const VIEW_LABEL_VIEW_BASIC = 'LABEL_VIEW_BASIC';
  
  public const VIEW_LABEL_VIEW_FULL = 'LABEL_VIEW_FULL';
  
  public $copyMode;
  
  public $languageCode;
  
  public $useAdminAccess;
  
  public $view;

  
  public function setCopyMode($copyMode)
  {
    $this->copyMode = $copyMode;
  }
  
  public function getCopyMode()
  {
    return $this->copyMode;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setUseAdminAccess($useAdminAccess)
  {
    $this->useAdminAccess = $useAdminAccess;
  }
  
  public function getUseAdminAccess()
  {
    return $this->useAdminAccess;
  }
  
  public function setView($view)
  {
    $this->view = $view;
  }
  
  public function getView()
  {
    return $this->view;
  }
}


class_alias(GoogleAppsDriveLabelsV2UpdateLabelCopyModeRequest::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2UpdateLabelCopyModeRequest');
