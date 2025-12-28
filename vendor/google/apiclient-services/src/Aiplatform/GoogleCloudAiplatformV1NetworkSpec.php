<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NetworkSpec extends \Google\Model
{
  
  public $enableInternetAccess;
  
  public $network;
  
  public $subnetwork;

  
  public function setEnableInternetAccess($enableInternetAccess)
  {
    $this->enableInternetAccess = $enableInternetAccess;
  }
  
  public function getEnableInternetAccess()
  {
    return $this->enableInternetAccess;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setSubnetwork($subnetwork)
  {
    $this->subnetwork = $subnetwork;
  }
  
  public function getSubnetwork()
  {
    return $this->subnetwork;
  }
}


class_alias(GoogleCloudAiplatformV1NetworkSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NetworkSpec');
