<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2IntentMessageTableCardRow extends \Google\Collection
{
  protected $collection_key = 'cells';
  protected $cellsType = GoogleCloudDialogflowV2IntentMessageTableCardCell::class;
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


class_alias(GoogleCloudDialogflowV2IntentMessageTableCardRow::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2IntentMessageTableCardRow');
