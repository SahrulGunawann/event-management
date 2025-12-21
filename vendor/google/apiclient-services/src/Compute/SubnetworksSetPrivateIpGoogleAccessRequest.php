<?php


namespace Google\Service\Compute;

class SubnetworksSetPrivateIpGoogleAccessRequest extends \Google\Model
{
  
  public $privateIpGoogleAccess;

  
  public function setPrivateIpGoogleAccess($privateIpGoogleAccess)
  {
    $this->privateIpGoogleAccess = $privateIpGoogleAccess;
  }
  
  public function getPrivateIpGoogleAccess()
  {
    return $this->privateIpGoogleAccess;
  }
}


class_alias(SubnetworksSetPrivateIpGoogleAccessRequest::class, 'Google_Service_Compute_SubnetworksSetPrivateIpGoogleAccessRequest');
