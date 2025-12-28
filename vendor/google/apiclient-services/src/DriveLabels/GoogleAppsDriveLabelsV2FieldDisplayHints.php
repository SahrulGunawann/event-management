<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2FieldDisplayHints extends \Google\Model
{
  
  public $disabled;
  
  public $hiddenInSearch;
  
  public $required;
  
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
  
  public function setRequired($required)
  {
    $this->required = $required;
  }
  
  public function getRequired()
  {
    return $this->required;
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


class_alias(GoogleAppsDriveLabelsV2FieldDisplayHints::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2FieldDisplayHints');
