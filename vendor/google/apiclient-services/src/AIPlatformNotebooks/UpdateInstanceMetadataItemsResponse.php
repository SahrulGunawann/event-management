<?php


namespace Google\Service\AIPlatformNotebooks;

class UpdateInstanceMetadataItemsResponse extends \Google\Model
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


class_alias(UpdateInstanceMetadataItemsResponse::class, 'Google_Service_AIPlatformNotebooks_UpdateInstanceMetadataItemsResponse');
