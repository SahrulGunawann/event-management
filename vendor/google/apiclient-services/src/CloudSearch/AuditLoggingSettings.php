<?php


namespace Google\Service\CloudSearch;

class AuditLoggingSettings extends \Google\Model
{
  
  public $logAdminReadActions;
  
  public $logDataReadActions;
  
  public $logDataWriteActions;
  
  public $project;

  
  public function setLogAdminReadActions($logAdminReadActions)
  {
    $this->logAdminReadActions = $logAdminReadActions;
  }
  
  public function getLogAdminReadActions()
  {
    return $this->logAdminReadActions;
  }
  
  public function setLogDataReadActions($logDataReadActions)
  {
    $this->logDataReadActions = $logDataReadActions;
  }
  
  public function getLogDataReadActions()
  {
    return $this->logDataReadActions;
  }
  
  public function setLogDataWriteActions($logDataWriteActions)
  {
    $this->logDataWriteActions = $logDataWriteActions;
  }
  
  public function getLogDataWriteActions()
  {
    return $this->logDataWriteActions;
  }
  
  public function setProject($project)
  {
    $this->project = $project;
  }
  
  public function getProject()
  {
    return $this->project;
  }
}


class_alias(AuditLoggingSettings::class, 'Google_Service_CloudSearch_AuditLoggingSettings');
