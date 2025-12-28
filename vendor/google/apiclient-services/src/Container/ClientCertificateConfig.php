<?php


namespace Google\Service\Container;

class ClientCertificateConfig extends \Google\Model
{
  
  public $issueClientCertificate;

  
  public function setIssueClientCertificate($issueClientCertificate)
  {
    $this->issueClientCertificate = $issueClientCertificate;
  }
  
  public function getIssueClientCertificate()
  {
    return $this->issueClientCertificate;
  }
}


class_alias(ClientCertificateConfig::class, 'Google_Service_Container_ClientCertificateConfig');
