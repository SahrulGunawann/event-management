<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2FieldProperties extends \Google\Model
{
  
  public $displayName;
  
  public $insertBeforeField;
  
  public $required;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setInsertBeforeField($insertBeforeField)
  {
    $this->insertBeforeField = $insertBeforeField;
  }
  
  public function getInsertBeforeField()
  {
    return $this->insertBeforeField;
  }
  
  public function setRequired($required)
  {
    $this->required = $required;
  }
  
  public function getRequired()
  {
    return $this->required;
  }
}


class_alias(GoogleAppsDriveLabelsV2FieldProperties::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2FieldProperties');
