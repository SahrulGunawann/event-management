<?php


namespace Google\Service\ContainerAnalysis;

class CVSS extends \Google\Model
{
  public const ATTACK_COMPLEXITY_ATTACK_COMPLEXITY_UNSPECIFIED = 'ATTACK_COMPLEXITY_UNSPECIFIED';
  public const ATTACK_COMPLEXITY_ATTACK_COMPLEXITY_LOW = 'ATTACK_COMPLEXITY_LOW';
  public const ATTACK_COMPLEXITY_ATTACK_COMPLEXITY_HIGH = 'ATTACK_COMPLEXITY_HIGH';
  public const ATTACK_COMPLEXITY_ATTACK_COMPLEXITY_MEDIUM = 'ATTACK_COMPLEXITY_MEDIUM';
  public const ATTACK_VECTOR_ATTACK_VECTOR_UNSPECIFIED = 'ATTACK_VECTOR_UNSPECIFIED';
  public const ATTACK_VECTOR_ATTACK_VECTOR_NETWORK = 'ATTACK_VECTOR_NETWORK';
  public const ATTACK_VECTOR_ATTACK_VECTOR_ADJACENT = 'ATTACK_VECTOR_ADJACENT';
  public const ATTACK_VECTOR_ATTACK_VECTOR_LOCAL = 'ATTACK_VECTOR_LOCAL';
  public const ATTACK_VECTOR_ATTACK_VECTOR_PHYSICAL = 'ATTACK_VECTOR_PHYSICAL';
  public const AUTHENTICATION_AUTHENTICATION_UNSPECIFIED = 'AUTHENTICATION_UNSPECIFIED';
  public const AUTHENTICATION_AUTHENTICATION_MULTIPLE = 'AUTHENTICATION_MULTIPLE';
  public const AUTHENTICATION_AUTHENTICATION_SINGLE = 'AUTHENTICATION_SINGLE';
  public const AUTHENTICATION_AUTHENTICATION_NONE = 'AUTHENTICATION_NONE';
  public const AVAILABILITY_IMPACT_IMPACT_UNSPECIFIED = 'IMPACT_UNSPECIFIED';
  public const AVAILABILITY_IMPACT_IMPACT_HIGH = 'IMPACT_HIGH';
  public const AVAILABILITY_IMPACT_IMPACT_LOW = 'IMPACT_LOW';
  public const AVAILABILITY_IMPACT_IMPACT_NONE = 'IMPACT_NONE';
  public const AVAILABILITY_IMPACT_IMPACT_PARTIAL = 'IMPACT_PARTIAL';
  public const AVAILABILITY_IMPACT_IMPACT_COMPLETE = 'IMPACT_COMPLETE';
  public const CONFIDENTIALITY_IMPACT_IMPACT_UNSPECIFIED = 'IMPACT_UNSPECIFIED';
  public const CONFIDENTIALITY_IMPACT_IMPACT_HIGH = 'IMPACT_HIGH';
  public const CONFIDENTIALITY_IMPACT_IMPACT_LOW = 'IMPACT_LOW';
  public const CONFIDENTIALITY_IMPACT_IMPACT_NONE = 'IMPACT_NONE';
  public const CONFIDENTIALITY_IMPACT_IMPACT_PARTIAL = 'IMPACT_PARTIAL';
  public const CONFIDENTIALITY_IMPACT_IMPACT_COMPLETE = 'IMPACT_COMPLETE';
  public const INTEGRITY_IMPACT_IMPACT_UNSPECIFIED = 'IMPACT_UNSPECIFIED';
  public const INTEGRITY_IMPACT_IMPACT_HIGH = 'IMPACT_HIGH';
  public const INTEGRITY_IMPACT_IMPACT_LOW = 'IMPACT_LOW';
  public const INTEGRITY_IMPACT_IMPACT_NONE = 'IMPACT_NONE';
  public const INTEGRITY_IMPACT_IMPACT_PARTIAL = 'IMPACT_PARTIAL';
  public const INTEGRITY_IMPACT_IMPACT_COMPLETE = 'IMPACT_COMPLETE';
  public const PRIVILEGES_REQUIRED_PRIVILEGES_REQUIRED_UNSPECIFIED = 'PRIVILEGES_REQUIRED_UNSPECIFIED';
  public const PRIVILEGES_REQUIRED_PRIVILEGES_REQUIRED_NONE = 'PRIVILEGES_REQUIRED_NONE';
  public const PRIVILEGES_REQUIRED_PRIVILEGES_REQUIRED_LOW = 'PRIVILEGES_REQUIRED_LOW';
  public const PRIVILEGES_REQUIRED_PRIVILEGES_REQUIRED_HIGH = 'PRIVILEGES_REQUIRED_HIGH';
  public const SCOPE_SCOPE_UNSPECIFIED = 'SCOPE_UNSPECIFIED';
  public const SCOPE_SCOPE_UNCHANGED = 'SCOPE_UNCHANGED';
  public const SCOPE_SCOPE_CHANGED = 'SCOPE_CHANGED';
  public const USER_INTERACTION_USER_INTERACTION_UNSPECIFIED = 'USER_INTERACTION_UNSPECIFIED';
  public const USER_INTERACTION_USER_INTERACTION_NONE = 'USER_INTERACTION_NONE';
  public const USER_INTERACTION_USER_INTERACTION_REQUIRED = 'USER_INTERACTION_REQUIRED';
  
  public $attackComplexity;
  
  public $attackVector;
  
  public $authentication;
  
  public $availabilityImpact;
  
  public $baseScore;
  
  public $confidentialityImpact;
  
  public $exploitabilityScore;
  
  public $impactScore;
  
  public $integrityImpact;
  
  public $privilegesRequired;
  
  public $scope;
  
  public $userInteraction;

  
  public function setAttackComplexity($attackComplexity)
  {
    $this->attackComplexity = $attackComplexity;
  }
  
  public function getAttackComplexity()
  {
    return $this->attackComplexity;
  }
  
  public function setAttackVector($attackVector)
  {
    $this->attackVector = $attackVector;
  }
  
  public function getAttackVector()
  {
    return $this->attackVector;
  }
  
  public function setAuthentication($authentication)
  {
    $this->authentication = $authentication;
  }
  
  public function getAuthentication()
  {
    return $this->authentication;
  }
  
  public function setAvailabilityImpact($availabilityImpact)
  {
    $this->availabilityImpact = $availabilityImpact;
  }
  
  public function getAvailabilityImpact()
  {
    return $this->availabilityImpact;
  }
  
  public function setBaseScore($baseScore)
  {
    $this->baseScore = $baseScore;
  }
  
  public function getBaseScore()
  {
    return $this->baseScore;
  }
  
  public function setConfidentialityImpact($confidentialityImpact)
  {
    $this->confidentialityImpact = $confidentialityImpact;
  }
  
  public function getConfidentialityImpact()
  {
    return $this->confidentialityImpact;
  }
  
  public function setExploitabilityScore($exploitabilityScore)
  {
    $this->exploitabilityScore = $exploitabilityScore;
  }
  
  public function getExploitabilityScore()
  {
    return $this->exploitabilityScore;
  }
  
  public function setImpactScore($impactScore)
  {
    $this->impactScore = $impactScore;
  }
  
  public function getImpactScore()
  {
    return $this->impactScore;
  }
  
  public function setIntegrityImpact($integrityImpact)
  {
    $this->integrityImpact = $integrityImpact;
  }
  
  public function getIntegrityImpact()
  {
    return $this->integrityImpact;
  }
  
  public function setPrivilegesRequired($privilegesRequired)
  {
    $this->privilegesRequired = $privilegesRequired;
  }
  
  public function getPrivilegesRequired()
  {
    return $this->privilegesRequired;
  }
  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
  
  public function setUserInteraction($userInteraction)
  {
    $this->userInteraction = $userInteraction;
  }
  
  public function getUserInteraction()
  {
    return $this->userInteraction;
  }
}


class_alias(CVSS::class, 'Google_Service_ContainerAnalysis_CVSS');
