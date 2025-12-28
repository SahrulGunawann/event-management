<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseResponse extends \Google\Model
{
  protected $createFieldType = GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseCreateFieldResponse::class;
  protected $createFieldDataType = '';
  protected $createSelectionChoiceType = GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseCreateSelectionChoiceResponse::class;
  protected $createSelectionChoiceDataType = '';
  protected $deleteFieldType = GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseDeleteFieldResponse::class;
  protected $deleteFieldDataType = '';
  protected $deleteSelectionChoiceType = GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseDeleteSelectionChoiceResponse::class;
  protected $deleteSelectionChoiceDataType = '';
  protected $disableFieldType = GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseDisableFieldResponse::class;
  protected $disableFieldDataType = '';
  protected $disableSelectionChoiceType = GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseDisableSelectionChoiceResponse::class;
  protected $disableSelectionChoiceDataType = '';
  protected $enableFieldType = GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseEnableFieldResponse::class;
  protected $enableFieldDataType = '';
  protected $enableSelectionChoiceType = GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseEnableSelectionChoiceResponse::class;
  protected $enableSelectionChoiceDataType = '';
  protected $updateFieldDataType = '';
  protected $updateFieldTypeType = GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseUpdateFieldTypeResponse::class;
  protected $updateFieldTypeDataType = '';
  protected $updateLabelType = GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseUpdateLabelPropertiesResponse::class;
  protected $updateLabelDataType = '';
  protected $updateSelectionChoicePropertiesType = GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseUpdateSelectionChoicePropertiesResponse::class;
  protected $updateSelectionChoicePropertiesDataType = '';

  
  public function setCreateField(GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseCreateFieldResponse $createField)
  {
    $this->createField = $createField;
  }
  
  public function getCreateField()
  {
    return $this->createField;
  }
  
  public function setCreateSelectionChoice(GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseCreateSelectionChoiceResponse $createSelectionChoice)
  {
    $this->createSelectionChoice = $createSelectionChoice;
  }
  
  public function getCreateSelectionChoice()
  {
    return $this->createSelectionChoice;
  }
  
  public function setDeleteField(GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseDeleteFieldResponse $deleteField)
  {
    $this->deleteField = $deleteField;
  }
  
  public function getDeleteField()
  {
    return $this->deleteField;
  }
  
  public function setDeleteSelectionChoice(GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseDeleteSelectionChoiceResponse $deleteSelectionChoice)
  {
    $this->deleteSelectionChoice = $deleteSelectionChoice;
  }
  
  public function getDeleteSelectionChoice()
  {
    return $this->deleteSelectionChoice;
  }
  
  public function setDisableField(GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseDisableFieldResponse $disableField)
  {
    $this->disableField = $disableField;
  }
  
  public function getDisableField()
  {
    return $this->disableField;
  }
  
  public function setDisableSelectionChoice(GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseDisableSelectionChoiceResponse $disableSelectionChoice)
  {
    $this->disableSelectionChoice = $disableSelectionChoice;
  }
  
  public function getDisableSelectionChoice()
  {
    return $this->disableSelectionChoice;
  }
  
  public function setEnableField(GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseEnableFieldResponse $enableField)
  {
    $this->enableField = $enableField;
  }
  
  public function getEnableField()
  {
    return $this->enableField;
  }
  
  public function setEnableSelectionChoice(GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseEnableSelectionChoiceResponse $enableSelectionChoice)
  {
    $this->enableSelectionChoice = $enableSelectionChoice;
  }
  
  public function getEnableSelectionChoice()
  {
    return $this->enableSelectionChoice;
  }
  
  public function setUpdateField(GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseUpdateFieldPropertiesResponse $updateField)
  {
    $this->updateField = $updateField;
  }
  
  public function getUpdateField()
  {
    return $this->updateField;
  }
  
  public function setUpdateFieldType(GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseUpdateFieldTypeResponse $updateFieldType)
  {
    $this->updateFieldType = $updateFieldType;
  }
  
  public function getUpdateFieldType()
  {
    return $this->updateFieldType;
  }
  
  public function setUpdateLabel(GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseUpdateLabelPropertiesResponse $updateLabel)
  {
    $this->updateLabel = $updateLabel;
  }
  
  public function getUpdateLabel()
  {
    return $this->updateLabel;
  }
  
  public function setUpdateSelectionChoiceProperties(GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseUpdateSelectionChoicePropertiesResponse $updateSelectionChoiceProperties)
  {
    $this->updateSelectionChoiceProperties = $updateSelectionChoiceProperties;
  }
  
  public function getUpdateSelectionChoiceProperties()
  {
    return $this->updateSelectionChoiceProperties;
  }
}


class_alias(GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseResponse::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseResponse');
