<?php


namespace Google\Service\CertificateAuthorityService;

class IssuancePolicy extends \Google\Collection
{
  protected $collection_key = 'allowedKeyTypes';
  protected $allowedIssuanceModesType = IssuanceModes::class;
  protected $allowedIssuanceModesDataType = '';
  protected $allowedKeyTypesType = AllowedKeyType::class;
  protected $allowedKeyTypesDataType = 'array';
  
  public $backdateDuration;
  protected $baselineValuesType = X509Parameters::class;
  protected $baselineValuesDataType = '';
  protected $identityConstraintsType = CertificateIdentityConstraints::class;
  protected $identityConstraintsDataType = '';
  
  public $maximumLifetime;
  protected $passthroughExtensionsType = CertificateExtensionConstraints::class;
  protected $passthroughExtensionsDataType = '';

  
  public function setAllowedIssuanceModes(IssuanceModes $allowedIssuanceModes)
  {
    $this->allowedIssuanceModes = $allowedIssuanceModes;
  }
  
  public function getAllowedIssuanceModes()
  {
    return $this->allowedIssuanceModes;
  }
  
  public function setAllowedKeyTypes($allowedKeyTypes)
  {
    $this->allowedKeyTypes = $allowedKeyTypes;
  }
  
  public function getAllowedKeyTypes()
  {
    return $this->allowedKeyTypes;
  }
  
  public function setBackdateDuration($backdateDuration)
  {
    $this->backdateDuration = $backdateDuration;
  }
  
  public function getBackdateDuration()
  {
    return $this->backdateDuration;
  }
  
  public function setBaselineValues(X509Parameters $baselineValues)
  {
    $this->baselineValues = $baselineValues;
  }
  
  public function getBaselineValues()
  {
    return $this->baselineValues;
  }
  
  public function setIdentityConstraints(CertificateIdentityConstraints $identityConstraints)
  {
    $this->identityConstraints = $identityConstraints;
  }
  
  public function getIdentityConstraints()
  {
    return $this->identityConstraints;
  }
  
  public function setMaximumLifetime($maximumLifetime)
  {
    $this->maximumLifetime = $maximumLifetime;
  }
  
  public function getMaximumLifetime()
  {
    return $this->maximumLifetime;
  }
  
  public function setPassthroughExtensions(CertificateExtensionConstraints $passthroughExtensions)
  {
    $this->passthroughExtensions = $passthroughExtensions;
  }
  
  public function getPassthroughExtensions()
  {
    return $this->passthroughExtensions;
  }
}


class_alias(IssuancePolicy::class, 'Google_Service_CertificateAuthorityService_IssuancePolicy');
