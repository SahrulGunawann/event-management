<?php


namespace Google\Service\BigQueryConnectionService;

class ConnectorConfigurationPrivateServiceConnect extends \Google\Model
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


class_alias(ConnectorConfigurationPrivateServiceConnect::class, 'Google_Service_BigQueryConnectionService_ConnectorConfigurationPrivateServiceConnect');
