<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2DeltaUpdateLabelRequestCreateFieldRequest extends \Google\Model
{
  protected $fieldType = GoogleAppsDriveLabelsV2Field::class;
  protected $fieldDataType = '';

  
  public function setField(GoogleAppsDriveLabelsV2Field $field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
}


class_alias(GoogleAppsDriveLabelsV2DeltaUpdateLabelRequestCreateFieldRequest::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2DeltaUpdateLabelRequestCreateFieldRequest');
