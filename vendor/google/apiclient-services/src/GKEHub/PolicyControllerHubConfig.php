<?php


namespace Google\Service\GKEHub;

class PolicyControllerHubConfig extends \Google\Collection
{
  
  public const INSTALL_SPEC_INSTALL_SPEC_UNSPECIFIED = 'INSTALL_SPEC_UNSPECIFIED';
  
  public const INSTALL_SPEC_INSTALL_SPEC_NOT_INSTALLED = 'INSTALL_SPEC_NOT_INSTALLED';
  
  public const INSTALL_SPEC_INSTALL_SPEC_ENABLED = 'INSTALL_SPEC_ENABLED';
  
  public const INSTALL_SPEC_INSTALL_SPEC_SUSPENDED = 'INSTALL_SPEC_SUSPENDED';
  
  public const INSTALL_SPEC_INSTALL_SPEC_DETACHED = 'INSTALL_SPEC_DETACHED';
  protected $collection_key = 'exemptableNamespaces';
  
  public $auditIntervalSeconds;
  
  public $constraintViolationLimit;
  protected $deploymentConfigsType = PolicyControllerPolicyControllerDeploymentConfig::class;
  protected $deploymentConfigsDataType = 'map';
  
  public $exemptableNamespaces;
  
  public $installSpec;
  
  public $logDeniesEnabled;
  protected $monitoringType = PolicyControllerMonitoringConfig::class;
  protected $monitoringDataType = '';
  
  public $mutationEnabled;
  protected $policyContentType = PolicyControllerPolicyContentSpec::class;
  protected $policyContentDataType = '';
  
  public $referentialRulesEnabled;

  
  public function setAuditIntervalSeconds($auditIntervalSeconds)
  {
    $this->auditIntervalSeconds = $auditIntervalSeconds;
  }
  
  public function getAuditIntervalSeconds()
  {
    return $this->auditIntervalSeconds;
  }
  
  public function setConstraintViolationLimit($constraintViolationLimit)
  {
    $this->constraintViolationLimit = $constraintViolationLimit;
  }
  
  public function getConstraintViolationLimit()
  {
    return $this->constraintViolationLimit;
  }
  
  public function setDeploymentConfigs($deploymentConfigs)
  {
    $this->deploymentConfigs = $deploymentConfigs;
  }
  
  public function getDeploymentConfigs()
  {
    return $this->deploymentConfigs;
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
  
  public function setMonitoring(PolicyControllerMonitoringConfig $monitoring)
  {
    $this->monitoring = $monitoring;
  }
  
  public function getMonitoring()
  {
    return $this->monitoring;
  }
  
  public function setMutationEnabled($mutationEnabled)
  {
    $this->mutationEnabled = $mutationEnabled;
  }
  
  public function getMutationEnabled()
  {
    return $this->mutationEnabled;
  }
  
  public function setPolicyContent(PolicyControllerPolicyContentSpec $policyContent)
  {
    $this->policyContent = $policyContent;
  }
  
  public function getPolicyContent()
  {
    return $this->policyContent;
  }
  
  public function setReferentialRulesEnabled($referentialRulesEnabled)
  {
    $this->referentialRulesEnabled = $referentialRulesEnabled;
  }
  
  public function getReferentialRulesEnabled()
  {
    return $this->referentialRulesEnabled;
  }
}


class_alias(PolicyControllerHubConfig::class, 'Google_Service_GKEHub_PolicyControllerHubConfig');
