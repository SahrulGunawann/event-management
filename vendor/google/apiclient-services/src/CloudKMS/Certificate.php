<?php


namespace Google\Service\CloudKMS;

class Certificate extends \Google\Collection
{
  protected $collection_key = 'subjectAlternativeDnsNames';
  
  public $issuer;
  
  public $notAfterTime;
  
  public $notBeforeTime;
  
  public $parsed;
  
  public $rawDer;
  
  public $serialNumber;
  
  public $sha256Fingerprint;
  
  public $subject;
  
  public $subjectAlternativeDnsNames;

  
  public function setIssuer($issuer)
  {
    $this->issuer = $issuer;
  }
  
  public function getIssuer()
  {
    return $this->issuer;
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
  
  public function setParsed($parsed)
  {
    $this->parsed = $parsed;
  }
  
  public function getParsed()
  {
    return $this->parsed;
  }
  
  public function setRawDer($rawDer)
  {
    $this->rawDer = $rawDer;
  }
  
  public function getRawDer()
  {
    return $this->rawDer;
  }
  
  public function setSerialNumber($serialNumber)
  {
    $this->serialNumber = $serialNumber;
  }
  
  public function getSerialNumber()
  {
    return $this->serialNumber;
  }
  
  public function setSha256Fingerprint($sha256Fingerprint)
  {
    $this->sha256Fingerprint = $sha256Fingerprint;
  }
  
  public function getSha256Fingerprint()
  {
    return $this->sha256Fingerprint;
  }
  
  public function setSubject($subject)
  {
    $this->subject = $subject;
  }
  
  public function getSubject()
  {
    return $this->subject;
  }
  
  public function setSubjectAlternativeDnsNames($subjectAlternativeDnsNames)
  {
    $this->subjectAlternativeDnsNames = $subjectAlternativeDnsNames;
  }
  
  public function getSubjectAlternativeDnsNames()
  {
    return $this->subjectAlternativeDnsNames;
  }
}


class_alias(Certificate::class, 'Google_Service_CloudKMS_Certificate');
