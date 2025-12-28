<?php


namespace Google\Service\CertificateAuthorityService;

class Certificate extends \Google\Collection
{
  
  public const SUBJECT_MODE_SUBJECT_REQUEST_MODE_UNSPECIFIED = 'SUBJECT_REQUEST_MODE_UNSPECIFIED';
  
  public const SUBJECT_MODE_DEFAULT = 'DEFAULT';
  
  public const SUBJECT_MODE_RDN_SEQUENCE = 'RDN_SEQUENCE';
  
  public const SUBJECT_MODE_REFLECTED_SPIFFE = 'REFLECTED_SPIFFE';
  protected $collection_key = 'pemCertificateChain';
  protected $certificateDescriptionType = CertificateDescription::class;
  protected $certificateDescriptionDataType = '';
  
  public $certificateTemplate;
  protected $configType = CertificateConfig::class;
  protected $configDataType = '';
  
  public $createTime;
  
  public $issuerCertificateAuthority;
  
  public $labels;
  
  public $lifetime;
  
  public $name;
  
  public $pemCertificate;
  
  public $pemCertificateChain;
  
  public $pemCsr;
  protected $revocationDetailsType = RevocationDetails::class;
  protected $revocationDetailsDataType = '';
  
  public $subjectMode;
  
  public $updateTime;

  
  public function setCertificateDescription(CertificateDescription $certificateDescription)
  {
    $this->certificateDescription = $certificateDescription;
  }
  
  public function getCertificateDescription()
  {
    return $this->certificateDescription;
  }
  
  public function setCertificateTemplate($certificateTemplate)
  {
    $this->certificateTemplate = $certificateTemplate;
  }
  
  public function getCertificateTemplate()
  {
    return $this->certificateTemplate;
  }
  
  public function setConfig(CertificateConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setIssuerCertificateAuthority($issuerCertificateAuthority)
  {
    $this->issuerCertificateAuthority = $issuerCertificateAuthority;
  }
  
  public function getIssuerCertificateAuthority()
  {
    return $this->issuerCertificateAuthority;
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
  
  public function setPemCertificate($pemCertificate)
  {
    $this->pemCertificate = $pemCertificate;
  }
  
  public function getPemCertificate()
  {
    return $this->pemCertificate;
  }
  
  public function setPemCertificateChain($pemCertificateChain)
  {
    $this->pemCertificateChain = $pemCertificateChain;
  }
  
  public function getPemCertificateChain()
  {
    return $this->pemCertificateChain;
  }
  
  public function setPemCsr($pemCsr)
  {
    $this->pemCsr = $pemCsr;
  }
  
  public function getPemCsr()
  {
    return $this->pemCsr;
  }
  
  public function setRevocationDetails(RevocationDetails $revocationDetails)
  {
    $this->revocationDetails = $revocationDetails;
  }
  
  public function getRevocationDetails()
  {
    return $this->revocationDetails;
  }
  
  public function setSubjectMode($subjectMode)
  {
    $this->subjectMode = $subjectMode;
  }
  
  public function getSubjectMode()
  {
    return $this->subjectMode;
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


class_alias(Certificate::class, 'Google_Service_CertificateAuthorityService_Certificate');
