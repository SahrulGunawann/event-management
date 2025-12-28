<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2DeltaUpdateLabelRequestCreateSelectionChoiceRequest extends \Google\Model
{
  protected $choiceType = GoogleAppsDriveLabelsV2FieldSelectionOptionsChoice::class;
  protected $choiceDataType = '';
  
  public $fieldId;

  
  public function setChoice(GoogleAppsDriveLabelsV2FieldSelectionOptionsChoice $choice)
  {
    $this->choice = $choice;
  }
  
  public function getChoice()
  {
    return $this->choice;
  }
  
  public function setFieldId($fieldId)
  {
    $this->fieldId = $fieldId;
  }
  
  public function getFieldId()
  {
    return $this->fieldId;
  }
}


class_alias(GoogleAppsDriveLabelsV2DeltaUpdateLabelRequestCreateSelectionChoiceRequest::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2DeltaUpdateLabelRequestCreateSelectionChoiceRequest');
