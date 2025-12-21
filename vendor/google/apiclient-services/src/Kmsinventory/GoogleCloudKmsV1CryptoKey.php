<?php


namespace Google\Service\Kmsinventory;

class GoogleCloudKmsV1CryptoKey extends \Google\Model
{
  
  public const PURPOSE_CRYPTO_KEY_PURPOSE_UNSPECIFIED = 'CRYPTO_KEY_PURPOSE_UNSPECIFIED';
  
  public const PURPOSE_ENCRYPT_DECRYPT = 'ENCRYPT_DECRYPT';
  
  public const PURPOSE_ASYMMETRIC_SIGN = 'ASYMMETRIC_SIGN';
  
  public const PURPOSE_ASYMMETRIC_DECRYPT = 'ASYMMETRIC_DECRYPT';
  
  public const PURPOSE_RAW_ENCRYPT_DECRYPT = 'RAW_ENCRYPT_DECRYPT';
  
  public const PURPOSE_MAC = 'MAC';
  
  public const PURPOSE_KEY_ENCAPSULATION = 'KEY_ENCAPSULATION';
  
  public $createTime;
  
  public $cryptoKeyBackend;
  
  public $destroyScheduledDuration;
  
  public $importOnly;
  protected $keyAccessJustificationsPolicyType = GoogleCloudKmsV1KeyAccessJustificationsPolicy::class;
  protected $keyAccessJustificationsPolicyDataType = '';
  
  public $labels;
  
  public $name;
  
  public $nextRotationTime;
  protected $primaryType = GoogleCloudKmsV1CryptoKeyVersion::class;
  protected $primaryDataType = '';
  
  public $purpose;
  
  public $rotationPeriod;
  protected $versionTemplateType = GoogleCloudKmsV1CryptoKeyVersionTemplate::class;
  protected $versionTemplateDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCryptoKeyBackend($cryptoKeyBackend)
  {
    $this->cryptoKeyBackend = $cryptoKeyBackend;
  }
  
  public function getCryptoKeyBackend()
  {
    return $this->cryptoKeyBackend;
  }
  
  public function setDestroyScheduledDuration($destroyScheduledDuration)
  {
    $this->destroyScheduledDuration = $destroyScheduledDuration;
  }
  
  public function getDestroyScheduledDuration()
  {
    return $this->destroyScheduledDuration;
  }
  
  public function setImportOnly($importOnly)
  {
    $this->importOnly = $importOnly;
  }
  
  public function getImportOnly()
  {
    return $this->importOnly;
  }
  
  public function setKeyAccessJustificationsPolicy(GoogleCloudKmsV1KeyAccessJustificationsPolicy $keyAccessJustificationsPolicy)
  {
    $this->keyAccessJustificationsPolicy = $keyAccessJustificationsPolicy;
  }
  
  public function getKeyAccessJustificationsPolicy()
  {
    return $this->keyAccessJustificationsPolicy;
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
  
  public function setNextRotationTime($nextRotationTime)
  {
    $this->nextRotationTime = $nextRotationTime;
  }
  
  public function getNextRotationTime()
  {
    return $this->nextRotationTime;
  }
  
  public function setPrimary(GoogleCloudKmsV1CryptoKeyVersion $primary)
  {
    $this->primary = $primary;
  }
  
  public function getPrimary()
  {
    return $this->primary;
  }
  
  public function setPurpose($purpose)
  {
    $this->purpose = $purpose;
  }
  
  public function getPurpose()
  {
    return $this->purpose;
  }
  
  public function setRotationPeriod($rotationPeriod)
  {
    $this->rotationPeriod = $rotationPeriod;
  }
  
  public function getRotationPeriod()
  {
    return $this->rotationPeriod;
  }
  
  public function setVersionTemplate(GoogleCloudKmsV1CryptoKeyVersionTemplate $versionTemplate)
  {
    $this->versionTemplate = $versionTemplate;
  }
  
  public function getVersionTemplate()
  {
    return $this->versionTemplate;
  }
}


class_alias(GoogleCloudKmsV1CryptoKey::class, 'Google_Service_Kmsinventory_GoogleCloudKmsV1CryptoKey');
