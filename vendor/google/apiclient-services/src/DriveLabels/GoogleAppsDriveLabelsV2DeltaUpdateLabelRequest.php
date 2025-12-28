<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2DeltaUpdateLabelRequest extends \Google\Collection
{
  
  public const VIEW_LABEL_VIEW_BASIC = 'LABEL_VIEW_BASIC';
  
  public const VIEW_LABEL_VIEW_FULL = 'LABEL_VIEW_FULL';
  protected $collection_key = 'requests';
  
  public $languageCode;
  protected $requestsType = GoogleAppsDriveLabelsV2DeltaUpdateLabelRequestRequest::class;
  protected $requestsDataType = 'array';
  
  public $useAdminAccess;
  
  public $view;
  protected $writeControlType = GoogleAppsDriveLabelsV2WriteControl::class;
  protected $writeControlDataType = '';

  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setRequests($requests)
  {
    $this->requests = $requests;
  }
  
  public function getRequests()
  {
    return $this->requests;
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
  
  public function setWriteControl(GoogleAppsDriveLabelsV2WriteControl $writeControl)
  {
    $this->writeControl = $writeControl;
  }
  
  public function getWriteControl()
  {
    return $this->writeControl;
  }
}


class_alias(GoogleAppsDriveLabelsV2DeltaUpdateLabelRequest::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2DeltaUpdateLabelRequest');
