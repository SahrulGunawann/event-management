<?php


namespace Google\Service\DatabaseMigrationService;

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


class_alias(PscInterfaceConfig::class, 'Google_Service_DatabaseMigrationService_PscInterfaceConfig');
