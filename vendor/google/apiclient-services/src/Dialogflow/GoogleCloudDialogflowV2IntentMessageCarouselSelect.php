<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2IntentMessageCarouselSelect extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = GoogleCloudDialogflowV2IntentMessageCarouselSelectItem::class;
  protected $itemsDataType = 'array';

  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
}


class_alias(GoogleCloudDialogflowV2IntentMessageCarouselSelect::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2IntentMessageCarouselSelect');
