<?php


namespace Google\Service\DisplayVideo;

class EditInventorySourceReadWriteAccessorsRequestAdvertisersUpdate extends \Google\Collection
{
  protected $collection_key = 'removedAdvertisers';
  
  public $addedAdvertisers;
  
  public $removedAdvertisers;

  
  public function setAddedAdvertisers($addedAdvertisers)
  {
    $this->addedAdvertisers = $addedAdvertisers;
  }
  
  public function getAddedAdvertisers()
  {
    return $this->addedAdvertisers;
  }
  
  public function setRemovedAdvertisers($removedAdvertisers)
  {
    $this->removedAdvertisers = $removedAdvertisers;
  }
  
  public function getRemovedAdvertisers()
  {
    return $this->removedAdvertisers;
  }
}


class_alias(EditInventorySourceReadWriteAccessorsRequestAdvertisersUpdate::class, 'Google_Service_DisplayVideo_EditInventorySourceReadWriteAccessorsRequestAdvertisersUpdate');
