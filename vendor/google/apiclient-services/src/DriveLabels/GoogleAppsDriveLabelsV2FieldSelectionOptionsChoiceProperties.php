<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2FieldSelectionOptionsChoiceProperties extends \Google\Model
{
  protected $badgeConfigType = GoogleAppsDriveLabelsV2BadgeConfig::class;
  protected $badgeConfigDataType = '';
  
  public $description;
  
  public $displayName;
  
  public $insertBeforeChoice;

  
  public function setBadgeConfig(GoogleAppsDriveLabelsV2BadgeConfig $badgeConfig)
  {
    $this->badgeConfig = $badgeConfig;
  }
  
  public function getBadgeConfig()
  {
    return $this->badgeConfig;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setInsertBeforeChoice($insertBeforeChoice)
  {
    $this->insertBeforeChoice = $insertBeforeChoice;
  }
  
  public function getInsertBeforeChoice()
  {
    return $this->insertBeforeChoice;
  }
}


class_alias(GoogleAppsDriveLabelsV2FieldSelectionOptionsChoiceProperties::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2FieldSelectionOptionsChoiceProperties');
