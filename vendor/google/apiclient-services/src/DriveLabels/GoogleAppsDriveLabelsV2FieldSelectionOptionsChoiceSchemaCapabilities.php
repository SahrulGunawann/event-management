<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2FieldSelectionOptionsChoiceSchemaCapabilities extends \Google\Model
{
  
  public $canDelete;
  
  public $canDisable;
  
  public $canEnable;
  
  public $canUpdate;

  
  public function setCanDelete($canDelete)
  {
    $this->canDelete = $canDelete;
  }
  
  public function getCanDelete()
  {
    return $this->canDelete;
  }
  
  public function setCanDisable($canDisable)
  {
    $this->canDisable = $canDisable;
  }
  
  public function getCanDisable()
  {
    return $this->canDisable;
  }
  
  public function setCanEnable($canEnable)
  {
    $this->canEnable = $canEnable;
  }
  
  public function getCanEnable()
  {
    return $this->canEnable;
  }
  
  public function setCanUpdate($canUpdate)
  {
    $this->canUpdate = $canUpdate;
  }
  
  public function getCanUpdate()
  {
    return $this->canUpdate;
  }
}


class_alias(GoogleAppsDriveLabelsV2FieldSelectionOptionsChoiceSchemaCapabilities::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2FieldSelectionOptionsChoiceSchemaCapabilities');
