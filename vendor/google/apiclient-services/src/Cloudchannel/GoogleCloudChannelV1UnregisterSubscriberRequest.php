<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1UnregisterSubscriberRequest extends \Google\Model
{
  
  public $account;
  
  public $integrator;
  
  public $serviceAccount;

  
  public function setAccount($account)
  {
    $this->account = $account;
  }
  
  public function getAccount()
  {
    return $this->account;
  }
  
  public function setIntegrator($integrator)
  {
    $this->integrator = $integrator;
  }
  
  public function getIntegrator()
  {
    return $this->integrator;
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


class_alias(GoogleCloudChannelV1UnregisterSubscriberRequest::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1UnregisterSubscriberRequest');
