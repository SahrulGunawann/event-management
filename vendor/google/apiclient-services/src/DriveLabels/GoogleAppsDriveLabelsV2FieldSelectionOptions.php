<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2FieldSelectionOptions extends \Google\Collection
{
  protected $collection_key = 'choices';
  protected $choicesType = GoogleAppsDriveLabelsV2FieldSelectionOptionsChoice::class;
  protected $choicesDataType = 'array';
  protected $listOptionsType = GoogleAppsDriveLabelsV2FieldListOptions::class;
  protected $listOptionsDataType = '';

  
  public function setChoices($choices)
  {
    $this->choices = $choices;
  }
  
  public function getChoices()
  {
    return $this->choices;
  }
  
  public function setListOptions(GoogleAppsDriveLabelsV2FieldListOptions $listOptions)
  {
    $this->listOptions = $listOptions;
  }
  
  public function getListOptions()
  {
    return $this->listOptions;
  }
}


class_alias(GoogleAppsDriveLabelsV2FieldSelectionOptions::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2FieldSelectionOptions');
