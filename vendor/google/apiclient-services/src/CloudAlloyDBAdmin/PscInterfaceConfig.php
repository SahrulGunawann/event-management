<?php


namespace Google\Service\CloudAlloyDBAdmin;

class PscInterfaceConfig extends \Google\Model
{
  
  public $networkAttachmentResource;

  
  public function setNetworkAttachmentResource($networkAttachmentResource)
  {
    $this->networkAttachmentResource = $networkAttachmentResource;
  }
  
  public function getNetworkAttachmentResource()
  {
    return $this->networkAttachmentResource;
  }
}


class_alias(PscInterfaceConfig::class, 'Google_Service_CloudAlloyDBAdmin_PscInterfaceConfig');
