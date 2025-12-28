<?php


namespace Google\Service\CertificateAuthorityService;

class CertificateConfig extends \Google\Model
{
  protected $publicKeyType = PublicKey::class;
  protected $publicKeyDataType = '';
  protected $subjectConfigType = SubjectConfig::class;
  protected $subjectConfigDataType = '';
  protected $subjectKeyIdType = CertificateConfigKeyId::class;
  protected $subjectKeyIdDataType = '';
  protected $x509ConfigType = X509Parameters::class;
  protected $x509ConfigDataType = '';

  
  public function setPublicKey(PublicKey $publicKey)
  {
    $this->publicKey = $publicKey;
  }
  
  public function getPublicKey()
  {
    return $this->publicKey;
  }
  
  public function setSubjectConfig(SubjectConfig $subjectConfig)
  {
    $this->subjectConfig = $subjectConfig;
  }
  
  public function getSubjectConfig()
  {
    return $this->subjectConfig;
  }
  
  public function setSubjectKeyId(CertificateConfigKeyId $subjectKeyId)
  {
    $this->subjectKeyId = $subjectKeyId;
  }
  
  public function getSubjectKeyId()
  {
    return $this->subjectKeyId;
  }
  
  public function setX509Config(X509Parameters $x509Config)
  {
    $this->x509Config = $x509Config;
  }
  
  public function getX509Config()
  {
    return $this->x509Config;
  }
}


class_alias(CertificateConfig::class, 'Google_Service_CertificateAuthorityService_CertificateConfig');
