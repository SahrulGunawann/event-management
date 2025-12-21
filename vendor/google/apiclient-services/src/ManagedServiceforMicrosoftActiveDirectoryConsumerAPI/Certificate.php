<?php


namespace Google\Service\ManagedServiceforMicrosoftActiveDirectoryConsumerAPI;

class Certificate extends \Google\Collection
{
  protected $collection_key = 'subjectAlternativeName';
  
  public $expireTime;
  protected $issuingCertificateType = Certificate::class;
  protected $issuingCertificateDataType = '';
  
  public $subject;
  
  public $subjectAlternativeName;
  
  public $thumbprint;

  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setIssuingCertificate(Certificate $issuingCertificate)
  {
    $this->issuingCertificate = $issuingCertificate;
  }
  
  public function getIssuingCertificate()
  {
    return $this->issuingCertificate;
  }
  
  public function setSubject($subject)
  {
    $this->subject = $subject;
  }
  
  public function getSubject()
  {
    return $this->subject;
  }
  
  public function setSubjectAlternativeName($subjectAlternativeName)
  {
    $this->subjectAlternativeName = $subjectAlternativeName;
  }
  
  public function getSubjectAlternativeName()
  {
    return $this->subjectAlternativeName;
  }
  
  public function setThumbprint($thumbprint)
  {
    $this->thumbprint = $thumbprint;
  }
  
  public function getThumbprint()
  {
    return $this->thumbprint;
  }
}


class_alias(Certificate::class, 'Google_Service_ManagedServiceforMicrosoftActiveDirectoryConsumerAPI_Certificate');
