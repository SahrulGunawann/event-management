<?php


namespace Google\Service\CertificateAuthorityService;

class SubjectDescription extends \Google\Model
{
  
  public $hexSerialNumber;
  
  public $lifetime;
  
  public $notAfterTime;
  
  public $notBeforeTime;
  protected $subjectType = Subject::class;
  protected $subjectDataType = '';
  protected $subjectAltNameType = SubjectAltNames::class;
  protected $subjectAltNameDataType = '';

  
  public function setHexSerialNumber($hexSerialNumber)
  {
    $this->hexSerialNumber = $hexSerialNumber;
  }
  
  public function getHexSerialNumber()
  {
    return $this->hexSerialNumber;
  }
  
  public function setLifetime($lifetime)
  {
    $this->lifetime = $lifetime;
  }
  
  public function getLifetime()
  {
    return $this->lifetime;
  }
  
  public function setNotAfterTime($notAfterTime)
  {
    $this->notAfterTime = $notAfterTime;
  }
  
  public function getNotAfterTime()
  {
    return $this->notAfterTime;
  }
  
  public function setNotBeforeTime($notBeforeTime)
  {
    $this->notBeforeTime = $notBeforeTime;
  }
  
  public function getNotBeforeTime()
  {
    return $this->notBeforeTime;
  }
  
  public function setSubject(Subject $subject)
  {
    $this->subject = $subject;
  }
  
  public function getSubject()
  {
    return $this->subject;
  }
  
  public function setSubjectAltName(SubjectAltNames $subjectAltName)
  {
    $this->subjectAltName = $subjectAltName;
  }
  
  public function getSubjectAltName()
  {
    return $this->subjectAltName;
  }
}


class_alias(SubjectDescription::class, 'Google_Service_CertificateAuthorityService_SubjectDescription');
