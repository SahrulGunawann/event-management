<?php


namespace Google\Service\CertificateManager;

class CertificateIssuanceConfig extends \Google\Model
{
  
  public const KEY_ALGORITHM_KEY_ALGORITHM_UNSPECIFIED = 'KEY_ALGORITHM_UNSPECIFIED';
  
  public const KEY_ALGORITHM_RSA_2048 = 'RSA_2048';
  
  public const KEY_ALGORITHM_ECDSA_P256 = 'ECDSA_P256';
  protected $certificateAuthorityConfigType = CertificateAuthorityConfig::class;
  protected $certificateAuthorityConfigDataType = '';
  
  public $createTime;
  
  public $description;
  
  public $keyAlgorithm;
  
  public $labels;
  
  public $lifetime;
  
  public $name;
  
  public $rotationWindowPercentage;
  
  public $updateTime;

  
  public function setCertificateAuthorityConfig(CertificateAuthorityConfig $certificateAuthorityConfig)
  {
    $this->certificateAuthorityConfig = $certificateAuthorityConfig;
  }
  
  public function getCertificateAuthorityConfig()
  {
    return $this->certificateAuthorityConfig;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setKeyAlgorithm($keyAlgorithm)
  {
    $this->keyAlgorithm = $keyAlgorithm;
  }
  
  public function getKeyAlgorithm()
  {
    return $this->keyAlgorithm;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLifetime($lifetime)
  {
    $this->lifetime = $lifetime;
  }
  
  public function getLifetime()
  {
    return $this->lifetime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRotationWindowPercentage($rotationWindowPercentage)
  {
    $this->rotationWindowPercentage = $rotationWindowPercentage;
  }
  
  public function getRotationWindowPercentage()
  {
    return $this->rotationWindowPercentage;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(CertificateIssuanceConfig::class, 'Google_Service_CertificateManager_CertificateIssuanceConfig');
