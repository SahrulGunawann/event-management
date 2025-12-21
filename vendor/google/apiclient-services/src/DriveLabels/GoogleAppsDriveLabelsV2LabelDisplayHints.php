<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2LabelDisplayHints extends \Google\Model
{
  
  public $disabled;
  
  public $hiddenInSearch;
  
  public $priority;
  
  public $shownInApply;

  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setHiddenInSearch($hiddenInSearch)
  {
    $this->hiddenInSearch = $hiddenInSearch;
  }
  
  public function getHiddenInSearch()
  {
    return $this->hiddenInSearch;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setShownInApply($shownInApply)
  {
    $this->shownInApply = $shownInApply;
  }
  
  public function getShownInApply()
  {
    return $this->shownInApply;
  }
}


class_alias(GoogleAppsDriveLabelsV2LabelDisplayHints::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2LabelDisplayHints');
