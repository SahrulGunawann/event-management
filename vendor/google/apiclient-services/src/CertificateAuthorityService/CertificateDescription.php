<?php


namespace Google\Service\CertificateAuthorityService;

class CertificateDescription extends \Google\Collection
{
  protected $collection_key = 'crlDistributionPoints';
  
  public $aiaIssuingCertificateUrls;
  protected $authorityKeyIdType = KeyId::class;
  protected $authorityKeyIdDataType = '';
  protected $certFingerprintType = CertificateFingerprint::class;
  protected $certFingerprintDataType = '';
  
  public $crlDistributionPoints;
  protected $publicKeyType = PublicKey::class;
  protected $publicKeyDataType = '';
  protected $subjectDescriptionType = SubjectDescription::class;
  protected $subjectDescriptionDataType = '';
  protected $subjectKeyIdType = KeyId::class;
  protected $subjectKeyIdDataType = '';
  
  public $tbsCertificateDigest;
  protected $x509DescriptionType = X509Parameters::class;
  protected $x509DescriptionDataType = '';

  
  public function setAiaIssuingCertificateUrls($aiaIssuingCertificateUrls)
  {
    $this->aiaIssuingCertificateUrls = $aiaIssuingCertificateUrls;
  }
  
  public function getAiaIssuingCertificateUrls()
  {
    return $this->aiaIssuingCertificateUrls;
  }
  
  public function setAuthorityKeyId(KeyId $authorityKeyId)
  {
    $this->authorityKeyId = $authorityKeyId;
  }
  
  public function getAuthorityKeyId()
  {
    return $this->authorityKeyId;
  }
  
  public function setCertFingerprint(CertificateFingerprint $certFingerprint)
  {
    $this->certFingerprint = $certFingerprint;
  }
  
  public function getCertFingerprint()
  {
    return $this->certFingerprint;
  }
  
  public function setCrlDistributionPoints($crlDistributionPoints)
  {
    $this->crlDistributionPoints = $crlDistributionPoints;
  }
  
  public function getCrlDistributionPoints()
  {
    return $this->crlDistributionPoints;
  }
  
  public function setPublicKey(PublicKey $publicKey)
  {
    $this->publicKey = $publicKey;
  }
  
  public function getPublicKey()
  {
    return $this->publicKey;
  }
  
  public function setSubjectDescription(SubjectDescription $subjectDescription)
  {
    $this->subjectDescription = $subjectDescription;
  }
  
  public function getSubjectDescription()
  {
    return $this->subjectDescription;
  }
  
  public function setSubjectKeyId(KeyId $subjectKeyId)
  {
    $this->subjectKeyId = $subjectKeyId;
  }
  
  public function getSubjectKeyId()
  {
    return $this->subjectKeyId;
  }
  
  public function setTbsCertificateDigest($tbsCertificateDigest)
  {
    $this->tbsCertificateDigest = $tbsCertificateDigest;
  }
  
  public function getTbsCertificateDigest()
  {
    return $this->tbsCertificateDigest;
  }
  
  public function setX509Description(X509Parameters $x509Description)
  {
    $this->x509Description = $x509Description;
  }
  
  public function getX509Description()
  {
    return $this->x509Description;
  }
}


class_alias(CertificateDescription::class, 'Google_Service_CertificateAuthorityService_CertificateDescription');
