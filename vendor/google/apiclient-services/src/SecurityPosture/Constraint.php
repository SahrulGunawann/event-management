<?php


namespace Google\Service\SecurityPosture;

class Constraint extends \Google\Model
{
  protected $orgPolicyConstraintType = OrgPolicyConstraint::class;
  protected $orgPolicyConstraintDataType = '';
  protected $orgPolicyConstraintCustomType = OrgPolicyConstraintCustom::class;
  protected $orgPolicyConstraintCustomDataType = '';
  protected $securityHealthAnalyticsCustomModuleType = SecurityHealthAnalyticsCustomModule::class;
  protected $securityHealthAnalyticsCustomModuleDataType = '';
  protected $securityHealthAnalyticsModuleType = SecurityHealthAnalyticsModule::class;
  protected $securityHealthAnalyticsModuleDataType = '';

  
  public function setOrgPolicyConstraint(OrgPolicyConstraint $orgPolicyConstraint)
  {
    $this->orgPolicyConstraint = $orgPolicyConstraint;
  }
  
  public function getOrgPolicyConstraint()
  {
    return $this->orgPolicyConstraint;
  }
  
  public function setOrgPolicyConstraintCustom(OrgPolicyConstraintCustom $orgPolicyConstraintCustom)
  {
    $this->orgPolicyConstraintCustom = $orgPolicyConstraintCustom;
  }
  
  public function getOrgPolicyConstraintCustom()
  {
    return $this->orgPolicyConstraintCustom;
  }
  
  public function setSecurityHealthAnalyticsCustomModule(SecurityHealthAnalyticsCustomModule $securityHealthAnalyticsCustomModule)
  {
    $this->securityHealthAnalyticsCustomModule = $securityHealthAnalyticsCustomModule;
  }
  
  public function getSecurityHealthAnalyticsCustomModule()
  {
    return $this->securityHealthAnalyticsCustomModule;
  }
  
  public function setSecurityHealthAnalyticsModule(SecurityHealthAnalyticsModule $securityHealthAnalyticsModule)
  {
    $this->securityHealthAnalyticsModule = $securityHealthAnalyticsModule;
  }
  
  public function getSecurityHealthAnalyticsModule()
  {
    return $this->securityHealthAnalyticsModule;
  }
}


class_alias(Constraint::class, 'Google_Service_SecurityPosture_Constraint');
