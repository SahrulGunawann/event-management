<?php


namespace Google\Service\BeyondCorp;

class PeeredVpc extends \Google\Model
{
  
  public $networkVpc;

  
  public function setNetworkVpc($networkVpc)
  {
    $this->networkVpc = $networkVpc;
  }
  
  public function getNetworkVpc()
  {
    return $this->networkVpc;
  }
}


class_alias(PeeredVpc::class, 'Google_Service_BeyondCorp_PeeredVpc');
