<?php


namespace Google\Service\GKEHub;

class PolicyControllerTemplateLibraryConfig extends \Google\Model
{
  
  public const INSTALLATION_INSTALLATION_UNSPECIFIED = 'INSTALLATION_UNSPECIFIED';
  
  public const INSTALLATION_NOT_INSTALLED = 'NOT_INSTALLED';
  
  public const INSTALLATION_ALL = 'ALL';
  
  public $installation;

  
  public function setInstallation($installation)
  {
    $this->installation = $installation;
  }
  
  public function getInstallation()
  {
    return $this->installation;
  }
}


class_alias(PolicyControllerTemplateLibraryConfig::class, 'Google_Service_GKEHub_PolicyControllerTemplateLibraryConfig');
