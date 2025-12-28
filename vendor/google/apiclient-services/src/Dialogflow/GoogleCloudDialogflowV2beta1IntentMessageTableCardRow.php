<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageTableCardRow extends \Google\Collection
{
  protected $collection_key = 'cells';
  protected $cellsType = GoogleCloudDialogflowV2beta1IntentMessageTableCardCell::class;
  protected $cellsDataType = 'array';
  
  public $dividerAfter;

  
  public function setCells($cells)
  {
    $this->cells = $cells;
  }
  
  public function getCells()
  {
    return $this->cells;
  }
  
  public function setDividerAfter($dividerAfter)
  {
    $this->dividerAfter = $dividerAfter;
  }
  
  public function getDividerAfter()
  {
    return $this->dividerAfter;
  }
}


class_alias(GoogleCloudDialogflowV2beta1IntentMessageTableCardRow::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageTableCardRow');
