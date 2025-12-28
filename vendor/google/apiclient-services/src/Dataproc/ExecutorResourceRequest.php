<?php


namespace Google\Service\Dataproc;

class ExecutorResourceRequest extends \Google\Model
{
  
  public $amount;
  
  public $discoveryScript;
  
  public $resourceName;
  
  public $vendor;

  
  public function setAmount($amount)
  {
    $this->amount = $amount;
  }
  
  public function getAmount()
  {
    return $this->amount;
  }
  
  public function setDiscoveryScript($discoveryScript)
  {
    $this->discoveryScript = $discoveryScript;
  }
  
  public function getDiscoveryScript()
  {
    return $this->discoveryScript;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setVendor($vendor)
  {
    $this->vendor = $vendor;
  }
  
  public function getVendor()
  {
    return $this->vendor;
  }
}


class_alias(ExecutorResourceRequest::class, 'Google_Service_Dataproc_ExecutorResourceRequest');
