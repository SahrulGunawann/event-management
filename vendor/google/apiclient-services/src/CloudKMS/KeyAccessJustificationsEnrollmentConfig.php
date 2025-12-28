<?php


namespace Google\Service\CloudKMS;

class KeyAccessJustificationsEnrollmentConfig extends \Google\Model
{
  
  public $auditLogging;
  
  public $policyEnforcement;

  
  public function setAuditLogging($auditLogging)
  {
    $this->auditLogging = $auditLogging;
  }
  
  public function getAuditLogging()
  {
    return $this->auditLogging;
  }
  
  public function setPolicyEnforcement($policyEnforcement)
  {
    $this->policyEnforcement = $policyEnforcement;
  }
  
  public function getPolicyEnforcement()
  {
    return $this->policyEnforcement;
  }
}


class_alias(KeyAccessJustificationsEnrollmentConfig::class, 'Google_Service_CloudKMS_KeyAccessJustificationsEnrollmentConfig');
