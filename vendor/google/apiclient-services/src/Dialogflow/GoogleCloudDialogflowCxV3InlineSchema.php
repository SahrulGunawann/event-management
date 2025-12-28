<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3InlineSchema extends \Google\Model
{
  
  public const TYPE_DATA_TYPE_UNSPECIFIED = 'DATA_TYPE_UNSPECIFIED';
  
  public const TYPE_STRING = 'STRING';
  
  public const TYPE_NUMBER = 'NUMBER';
  
  public const TYPE_BOOLEAN = 'BOOLEAN';
  
  public const TYPE_ARRAY = 'ARRAY';
  protected $itemsType = GoogleCloudDialogflowCxV3TypeSchema::class;
  protected $itemsDataType = '';
  
  public $type;

  
  public function setItems(GoogleCloudDialogflowCxV3TypeSchema $items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDialogflowCxV3InlineSchema::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3InlineSchema');
