<?php


namespace Google\Service\Eventarc;

class NetworkConfig extends \Google\Model
{
  
  public $networkAttachment;

  
  public function setNetworkAttachment($networkAttachment)
  {
    $this->networkAttachment = $networkAttachment;
  }
  
  public function getNetworkAttachment()
  {
    return $this->networkAttachment;
  }
}


class_alias(NetworkConfig::class, 'Google_Service_Eventarc_NetworkConfig');
