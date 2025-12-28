<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageListSelect extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = GoogleCloudDialogflowV2beta1IntentMessageListSelectItem::class;
  protected $itemsDataType = 'array';
  
  public $subtitle;
  
  public $title;

  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setSubtitle($subtitle)
  {
    $this->subtitle = $subtitle;
  }
  
  public function getSubtitle()
  {
    return $this->subtitle;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(GoogleCloudDialogflowV2beta1IntentMessageListSelect::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageListSelect');
