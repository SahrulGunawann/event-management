<?php


namespace Google\Service\CertificateAuthorityService;

class SubjectConfig extends \Google\Model
{
  protected $subjectType = Subject::class;
  protected $subjectDataType = '';
  protected $subjectAltNameType = SubjectAltNames::class;
  protected $subjectAltNameDataType = '';

  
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


class_alias(SubjectConfig::class, 'Google_Service_CertificateAuthorityService_SubjectConfig');
