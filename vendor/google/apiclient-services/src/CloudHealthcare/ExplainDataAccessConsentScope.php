<?php


namespace Google\Service\CloudHealthcare;

class ExplainDataAccessConsentScope extends \Google\Collection
{
  
  public const DECISION_CONSENT_DECISION_TYPE_UNSPECIFIED = 'CONSENT_DECISION_TYPE_UNSPECIFIED';
  
  public const DECISION_CONSENT_DECISION_TYPE_PERMIT = 'CONSENT_DECISION_TYPE_PERMIT';
  
  public const DECISION_CONSENT_DECISION_TYPE_DENY = 'CONSENT_DECISION_TYPE_DENY';
  protected $collection_key = 'exceptions';
  protected $accessorScopeType = ConsentAccessorScope::class;
  protected $accessorScopeDataType = '';
  
  public $decision;
  protected $enforcingConsentsType = ExplainDataAccessConsentInfo::class;
  protected $enforcingConsentsDataType = 'array';
  protected $exceptionsType = ExplainDataAccessConsentScope::class;
  protected $exceptionsDataType = 'array';

  
  public function setAccessorScope(ConsentAccessorScope $accessorScope)
  {
    $this->accessorScope = $accessorScope;
  }
  
  public function getAccessorScope()
  {
    return $this->accessorScope;
  }
  
  public function setDecision($decision)
  {
    $this->decision = $decision;
  }
  
  public function getDecision()
  {
    return $this->decision;
  }
  
  public function setEnforcingConsents($enforcingConsents)
  {
    $this->enforcingConsents = $enforcingConsents;
  }
  
  public function getEnforcingConsents()
  {
    return $this->enforcingConsents;
  }
  
  public function setExceptions($exceptions)
  {
    $this->exceptions = $exceptions;
  }
  
  public function getExceptions()
  {
    return $this->exceptions;
  }
}


class_alias(ExplainDataAccessConsentScope::class, 'Google_Service_CloudHealthcare_ExplainDataAccessConsentScope');
