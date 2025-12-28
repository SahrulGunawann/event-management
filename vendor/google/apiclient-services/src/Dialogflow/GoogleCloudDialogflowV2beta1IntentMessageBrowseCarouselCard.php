<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageBrowseCarouselCard extends \Google\Collection
{
  
  public const IMAGE_DISPLAY_OPTIONS_IMAGE_DISPLAY_OPTIONS_UNSPECIFIED = 'IMAGE_DISPLAY_OPTIONS_UNSPECIFIED';
  
  public const IMAGE_DISPLAY_OPTIONS_GRAY = 'GRAY';
  
  public const IMAGE_DISPLAY_OPTIONS_WHITE = 'WHITE';
  
  public const IMAGE_DISPLAY_OPTIONS_CROPPED = 'CROPPED';
  
  public const IMAGE_DISPLAY_OPTIONS_BLURRED_BACKGROUND = 'BLURRED_BACKGROUND';
  protected $collection_key = 'items';
  
  public $imageDisplayOptions;
  protected $itemsType = GoogleCloudDialogflowV2beta1IntentMessageBrowseCarouselCardBrowseCarouselCardItem::class;
  protected $itemsDataType = 'array';

  
  public function setImageDisplayOptions($imageDisplayOptions)
  {
    $this->imageDisplayOptions = $imageDisplayOptions;
  }
  
  public function getImageDisplayOptions()
  {
    return $this->imageDisplayOptions;
  }
  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
}


class_alias(GoogleCloudDialogflowV2beta1IntentMessageBrowseCarouselCard::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageBrowseCarouselCard');
