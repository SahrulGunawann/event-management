<?php


namespace Google\Service\AIPlatformNotebooks;

class UpdateInstanceMetadataItemsRequest extends \Google\Model
{
  
  public $items = [];

  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
}


class_alias(UpdateInstanceMetadataItemsRequest::class, 'Google_Service_AIPlatformNotebooks_UpdateInstanceMetadataItemsRequest');
