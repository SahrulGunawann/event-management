<?php


namespace Google\Service\DisplayVideo;

class EditGuaranteedOrderReadAccessorsRequest extends \Google\Collection
{
  protected $collection_key = 'removedAdvertisers';
  
  public $addedAdvertisers;
  
  public $partnerId;
  
  public $readAccessInherited;
  
  public $removedAdvertisers;

  
  public function setAddedAdvertisers($addedAdvertisers)
  {
    $this->addedAdvertisers = $addedAdvertisers;
  }
  
  public function getAddedAdvertisers()
  {
    return $this->addedAdvertisers;
  }
  
  public function setPartnerId($partnerId)
  {
    $this->partnerId = $partnerId;
  }
  
  public function getPartnerId()
  {
    return $this->partnerId;
  }
  
  public function setReadAccessInherited($readAccessInherited)
  {
    $this->readAccessInherited = $readAccessInherited;
  }
  
  public function getReadAccessInherited()
  {
    return $this->readAccessInherited;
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


class_alias(EditGuaranteedOrderReadAccessorsRequest::class, 'Google_Service_DisplayVideo_EditGuaranteedOrderReadAccessorsRequest');
