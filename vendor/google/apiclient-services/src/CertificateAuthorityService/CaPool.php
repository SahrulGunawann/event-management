<?php


namespace Google\Service\CertificateAuthorityService;

class CaPool extends \Google\Model
{
  
  public const TIER_TIER_UNSPECIFIED = 'TIER_UNSPECIFIED';
  
  public const TIER_ENTERPRISE = 'ENTERPRISE';
  
  public const TIER_DEVOPS = 'DEVOPS';
  protected $encryptionSpecType = EncryptionSpec::class;
  protected $encryptionSpecDataType = '';
  protected $issuancePolicyType = IssuancePolicy::class;
  protected $issuancePolicyDataType = '';
  
  public $labels;
  
  public $name;
  protected $publishingOptionsType = PublishingOptions::class;
  protected $publishingOptionsDataType = '';
  
  public $tier;

  
  public function setEncryptionSpec(EncryptionSpec $encryptionSpec)
  {
    $this->encryptionSpec = $encryptionSpec;
  }
  
  public function getEncryptionSpec()
  {
    return $this->encryptionSpec;
  }
  
  public function setIssuancePolicy(IssuancePolicy $issuancePolicy)
  {
    $this->issuancePolicy = $issuancePolicy;
  }
  
  public function getIssuancePolicy()
  {
    return $this->issuancePolicy;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPublishingOptions(PublishingOptions $publishingOptions)
  {
    $this->publishingOptions = $publishingOptions;
  }
  
  public function getPublishingOptions()
  {
    return $this->publishingOptions;
  }
  
  public function setTier($tier)
  {
    $this->tier = $tier;
  }
  
  public function getTier()
  {
    return $this->tier;
  }
}


class_alias(CaPool::class, 'Google_Service_CertificateAuthorityService_CaPool');
