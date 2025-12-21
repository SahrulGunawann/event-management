<?php


namespace Google\Service\GKEHub;

class ConfigManagementPolicyController extends \Google\Collection
{
  protected $collection_key = 'exemptableNamespaces';
  
  public $auditIntervalSeconds;
  
  public $enabled;
  
  public $exemptableNamespaces;
  
  public $logDeniesEnabled;
  protected $monitoringType = ConfigManagementPolicyControllerMonitoring::class;
  protected $monitoringDataType = '';
  
  public $mutationEnabled;
  
  public $referentialRulesEnabled;
  
  public $templateLibraryInstalled;
  
  public $updateTime;

  
  public function setAuditIntervalSeconds($auditIntervalSeconds)
  {
    $this->auditIntervalSeconds = $auditIntervalSeconds;
  }
  
  public function getAuditIntervalSeconds()
  {
    return $this->auditIntervalSeconds;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setExemptableNamespaces($exemptableNamespaces)
  {
    $this->exemptableNamespaces = $exemptableNamespaces;
  }
  
  public function getExemptableNamespaces()
  {
    return $this->exemptableNamespaces;
  }
  
  public function setLogDeniesEnabled($logDeniesEnabled)
  {
    $this->logDeniesEnabled = $logDeniesEnabled;
  }
  
  public function getLogDeniesEnabled()
  {
    return $this->logDeniesEnabled;
  }
  
  public function setMonitoring(ConfigManagementPolicyControllerMonitoring $monitoring)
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
  
  public function setReferentialRulesEnabled($referentialRulesEnabled)
  {
    $this->referentialRulesEnabled = $referentialRulesEnabled;
  }
  
  public function getReferentialRulesEnabled()
  {
    return $this->referentialRulesEnabled;
  }
  
  public function setTemplateLibraryInstalled($templateLibraryInstalled)
  {
    $this->templateLibraryInstalled = $templateLibraryInstalled;
  }
  
  public function getTemplateLibraryInstalled()
  {
    return $this->templateLibraryInstalled;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(ConfigManagementPolicyController::class, 'Google_Service_GKEHub_ConfigManagementPolicyController');
