<?php


namespace Google\Service\ShoppingContent;

class ServiceStoreConfigCutoffConfig extends \Google\Model
{
  protected $localCutoffTimeType = ServiceStoreConfigCutoffConfigLocalCutoffTime::class;
  protected $localCutoffTimeDataType = '';
  
  public $noDeliveryPostCutoff;
  
  public $storeCloseOffsetHours;

  
  public function setLocalCutoffTime(ServiceStoreConfigCutoffConfigLocalCutoffTime $localCutoffTime)
  {
    $this->localCutoffTime = $localCutoffTime;
  }
  
  public function getLocalCutoffTime()
  {
    return $this->localCutoffTime;
  }
  
  public function setNoDeliveryPostCutoff($noDeliveryPostCutoff)
  {
    $this->noDeliveryPostCutoff = $noDeliveryPostCutoff;
  }
  
  public function getNoDeliveryPostCutoff()
  {
    return $this->noDeliveryPostCutoff;
  }
  
  public function setStoreCloseOffsetHours($storeCloseOffsetHours)
  {
    $this->storeCloseOffsetHours = $storeCloseOffsetHours;
  }
  
  public function getStoreCloseOffsetHours()
  {
    return $this->storeCloseOffsetHours;
  }
}


class_alias(ServiceStoreConfigCutoffConfig::class, 'Google_Service_ShoppingContent_ServiceStoreConfigCutoffConfig');
