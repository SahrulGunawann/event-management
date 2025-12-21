<?php


namespace Google\Service\Datastream;

class PscInterfaceConfig extends \Google\Model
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


class_alias(PscInterfaceConfig::class, 'Google_Service_Datastream_PscInterfaceConfig');
