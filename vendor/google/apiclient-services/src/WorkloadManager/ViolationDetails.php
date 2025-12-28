<?php


namespace Google\Service\WorkloadManager;

class ViolationDetails extends \Google\Model
{
  
  public $asset;
  
  public $observed;
  
  public $serviceAccount;

  
  public function setAsset($asset)
  {
    $this->asset = $asset;
  }
  
  public function getAsset()
  {
    return $this->asset;
  }
  
  public function setObserved($observed)
  {
    $this->observed = $observed;
  }
  
  public function getObserved()
  {
    return $this->observed;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
}


class_alias(ViolationDetails::class, 'Google_Service_WorkloadManager_ViolationDetails');
