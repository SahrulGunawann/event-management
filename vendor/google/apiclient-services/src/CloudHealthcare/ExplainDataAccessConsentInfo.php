<?php


namespace Google\Service\CloudHealthcare;

class ExplainDataAccessConsentInfo extends \Google\Collection
{
  
  public const TYPE_CONSENT_POLICY_TYPE_UNSPECIFIED = 'CONSENT_POLICY_TYPE_UNSPECIFIED';
  
  public const TYPE_CONSENT_POLICY_TYPE_PATIENT = 'CONSENT_POLICY_TYPE_PATIENT';
  
  public const TYPE_CONSENT_POLICY_TYPE_ADMIN = 'CONSENT_POLICY_TYPE_ADMIN';
  protected $collection_key = 'variants';
  
  public $cascadeOrigins;
  
  public $consentResource;
  
  public $enforcementTime;
  protected $matchingAccessorScopesType = ConsentAccessorScope::class;
  protected $matchingAccessorScopesDataType = 'array';
  
  public $patientConsentOwner;
  
  public $type;
  
  public $variants;

  
  public function setCascadeOrigins($cascadeOrigins)
  {
    $this->cascadeOrigins = $cascadeOrigins;
  }
  
  public function getCascadeOrigins()
  {
    return $this->cascadeOrigins;
  }
  
  public function setConsentResource($consentResource)
  {
    $this->consentResource = $consentResource;
  }
  
  public function getConsentResource()
  {
    return $this->consentResource;
  }
  
  public function setEnforcementTime($enforcementTime)
  {
    $this->enforcementTime = $enforcementTime;
  }
  
  public function getEnforcementTime()
  {
    return $this->enforcementTime;
  }
  
  public function setMatchingAccessorScopes($matchingAccessorScopes)
  {
    $this->matchingAccessorScopes = $matchingAccessorScopes;
  }
  
  public function getMatchingAccessorScopes()
  {
    return $this->matchingAccessorScopes;
  }
  
  public function setPatientConsentOwner($patientConsentOwner)
  {
    $this->patientConsentOwner = $patientConsentOwner;
  }
  
  public function getPatientConsentOwner()
  {
    return $this->patientConsentOwner;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setVariants($variants)
  {
    $this->variants = $variants;
  }
  
  public function getVariants()
  {
    return $this->variants;
  }
}


class_alias(ExplainDataAccessConsentInfo::class, 'Google_Service_CloudHealthcare_ExplainDataAccessConsentInfo');
