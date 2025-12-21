<?php


namespace Google\Service\BinaryAuthorization;

class VerificationRule extends \Google\Collection
{
  
  public const TRUSTED_BUILDER_BUILDER_UNSPECIFIED = 'BUILDER_UNSPECIFIED';
  
  public const TRUSTED_BUILDER_GOOGLE_CLOUD_BUILD = 'GOOGLE_CLOUD_BUILD';
  protected $collection_key = 'trustedSourceRepoPatterns';
  protected $attestationSourceType = AttestationSource::class;
  protected $attestationSourceDataType = '';
  
  public $configBasedBuildRequired;
  
  public $customConstraints;
  
  public $trustedBuilder;
  
  public $trustedSourceRepoPatterns;

  
  public function setAttestationSource(AttestationSource $attestationSource)
  {
    $this->attestationSource = $attestationSource;
  }
  
  public function getAttestationSource()
  {
    return $this->attestationSource;
  }
  
  public function setConfigBasedBuildRequired($configBasedBuildRequired)
  {
    $this->configBasedBuildRequired = $configBasedBuildRequired;
  }
  
  public function getConfigBasedBuildRequired()
  {
    return $this->configBasedBuildRequired;
  }
  
  public function setCustomConstraints($customConstraints)
  {
    $this->customConstraints = $customConstraints;
  }
  
  public function getCustomConstraints()
  {
    return $this->customConstraints;
  }
  
  public function setTrustedBuilder($trustedBuilder)
  {
    $this->trustedBuilder = $trustedBuilder;
  }
  
  public function getTrustedBuilder()
  {
    return $this->trustedBuilder;
  }
  
  public function setTrustedSourceRepoPatterns($trustedSourceRepoPatterns)
  {
    $this->trustedSourceRepoPatterns = $trustedSourceRepoPatterns;
  }
  
  public function getTrustedSourceRepoPatterns()
  {
    return $this->trustedSourceRepoPatterns;
  }
}


class_alias(VerificationRule::class, 'Google_Service_BinaryAuthorization_VerificationRule');
