<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2FieldSelectionOptionsChoiceDisplayHints extends \Google\Model
{
  protected $badgeColorsType = GoogleAppsDriveLabelsV2BadgeColors::class;
  protected $badgeColorsDataType = '';
  
  public $badgePriority;
  protected $darkBadgeColorsType = GoogleAppsDriveLabelsV2BadgeColors::class;
  protected $darkBadgeColorsDataType = '';
  
  public $disabled;
  
  public $hiddenInSearch;
  
  public $shownInApply;

  
  public function setBadgeColors(GoogleAppsDriveLabelsV2BadgeColors $badgeColors)
  {
    $this->badgeColors = $badgeColors;
  }
  
  public function getBadgeColors()
  {
    return $this->badgeColors;
  }
  
  public function setBadgePriority($badgePriority)
  {
    $this->badgePriority = $badgePriority;
  }
  
  public function getBadgePriority()
  {
    return $this->badgePriority;
  }
  
  public function setDarkBadgeColors(GoogleAppsDriveLabelsV2BadgeColors $darkBadgeColors)
  {
    $this->darkBadgeColors = $darkBadgeColors;
  }
  
  public function getDarkBadgeColors()
  {
    return $this->darkBadgeColors;
  }
  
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
  
  public function setShownInApply($shownInApply)
  {
    $this->shownInApply = $shownInApply;
  }
  
  public function getShownInApply()
  {
    return $this->shownInApply;
  }
}


class_alias(GoogleAppsDriveLabelsV2FieldSelectionOptionsChoiceDisplayHints::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2FieldSelectionOptionsChoiceDisplayHints');
