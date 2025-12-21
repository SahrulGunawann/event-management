<?php


namespace Google\Service\DisplayVideo;

class EditInventorySourceReadWriteAccessorsRequest extends \Google\Model
{
  protected $advertisersUpdateType = EditInventorySourceReadWriteAccessorsRequestAdvertisersUpdate::class;
  protected $advertisersUpdateDataType = '';
  
  public $assignPartner;
  
  public $partnerId;

  
  public function setAdvertisersUpdate(EditInventorySourceReadWriteAccessorsRequestAdvertisersUpdate $advertisersUpdate)
  {
    $this->advertisersUpdate = $advertisersUpdate;
  }
  
  public function getAdvertisersUpdate()
  {
    return $this->advertisersUpdate;
  }
  
  public function setAssignPartner($assignPartner)
  {
    $this->assignPartner = $assignPartner;
  }
  
  public function getAssignPartner()
  {
    return $this->assignPartner;
  }
  
  public function setPartnerId($partnerId)
  {
    $this->partnerId = $partnerId;
  }
  
  public function getPartnerId()
  {
    return $this->partnerId;
  }
}


class_alias(EditInventorySourceReadWriteAccessorsRequest::class, 'Google_Service_DisplayVideo_EditInventorySourceReadWriteAccessorsRequest');
