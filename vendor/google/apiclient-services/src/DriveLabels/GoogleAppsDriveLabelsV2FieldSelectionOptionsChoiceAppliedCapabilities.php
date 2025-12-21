<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2FieldSelectionOptionsChoiceAppliedCapabilities extends \Google\Model
{
  
  public $canRead;
  
  public $canSearch;
  
  public $canSelect;

  
  public function setCanRead($canRead)
  {
    $this->canRead = $canRead;
  }
  
  public function getCanRead()
  {
    return $this->canRead;
  }
  
  public function setCanSearch($canSearch)
  {
    $this->canSearch = $canSearch;
  }
  
  public function getCanSearch()
  {
    return $this->canSearch;
  }
  
  public function setCanSelect($canSelect)
  {
    $this->canSelect = $canSelect;
  }
  
  public function getCanSelect()
  {
    return $this->canSelect;
  }
}


class_alias(GoogleAppsDriveLabelsV2FieldSelectionOptionsChoiceAppliedCapabilities::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2FieldSelectionOptionsChoiceAppliedCapabilities');
