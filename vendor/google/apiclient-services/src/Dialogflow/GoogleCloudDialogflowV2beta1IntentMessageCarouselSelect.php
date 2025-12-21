<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageCarouselSelect extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = GoogleCloudDialogflowV2beta1IntentMessageCarouselSelectItem::class;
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


class_alias(GoogleCloudDialogflowV2beta1IntentMessageCarouselSelect::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageCarouselSelect');
