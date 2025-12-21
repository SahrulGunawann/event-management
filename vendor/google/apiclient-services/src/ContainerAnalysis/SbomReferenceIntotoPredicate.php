<?php


namespace Google\Service\ContainerAnalysis;

class SbomReferenceIntotoPredicate extends \Google\Model
{
  
  public $digest;
  
  public $location;
  
  public $mimeType;
  
  public $referrerId;

  
  public function setDigest($digest)
  {
    $this->digest = $digest;
  }
  
  public function getDigest()
  {
    return $this->digest;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
  
  public function setReferrerId($referrerId)
  {
    $this->referrerId = $referrerId;
  }
  
  public function getReferrerId()
  {
    return $this->referrerId;
  }
}


class_alias(SbomReferenceIntotoPredicate::class, 'Google_Service_ContainerAnalysis_SbomReferenceIntotoPredicate');
