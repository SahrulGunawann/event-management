<?php


namespace Google\Service\GKEHub;

class PolicyControllerPolicyControllerHubConfig extends \Google\Collection
{
  protected $collection_key = 'exemptableNamespaces';
  
  public $auditIntervalSeconds;
  
  public $exemptableNamespaces;
  
  public $installSpec;
  
  public $logDeniesEnabled;
  
  public $referentialRulesEnabled;
  protected $templateLibraryConfigType = PolicyControllerTemplateLibraryConfig::class;
  protected $templateLibraryConfigDataType = '';

  
  public function setAuditIntervalSeconds($auditIntervalSeconds)
  {
    $this->auditIntervalSeconds = $auditIntervalSeconds;
  }
  
  public function getAuditIntervalSeconds()
  {
    return $this->auditIntervalSeconds;
  }
  
  public function setExemptableNamespaces($exemptableNamespaces)
  {
    $this->exemptableNamespaces = $exemptableNamespaces;
  }
  
  public function getExemptableNamespaces()
  {
    return $this->exemptableNamespaces;
  }
  
  public function setInstallSpec($installSpec)
  {
    $this->installSpec = $installSpec;
  }
  
  public function getInstallSpec()
  {
    return $this->installSpec;
  }
  
  public function setLogDeniesEnabled($logDeniesEnabled)
  {
    $this->logDeniesEnabled = $logDeniesEnabled;
  }
  
  public function getLogDeniesEnabled()
  {
    return $this->logDeniesEnabled;
  }
  
  public function setReferentialRulesEnabled($referentialRulesEnabled)
  {
    $this->referentialRulesEnabled = $referentialRulesEnabled;
  }
  
  public function getReferentialRulesEnabled()
  {
    return $this->referentialRulesEnabled;
  }
  
  public function setTemplateLibraryConfig(PolicyControllerTemplateLibraryConfig $templateLibraryConfig)
  {
    $this->templateLibraryConfig = $templateLibraryConfig;
  }
  
  public function getTemplateLibraryConfig()
  {
    return $this->templateLibraryConfig;
  }
}


class_alias(PolicyControllerPolicyControllerHubConfig::class, 'Google_Service_GKEHub_PolicyControllerPolicyControllerHubConfig');
