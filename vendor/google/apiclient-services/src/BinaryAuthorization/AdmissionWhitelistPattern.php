<?php


namespace Google\Service\BinaryAuthorization;

class AdmissionWhitelistPattern extends \Google\Model
{
  
  public $namePattern;

  
  public function setNamePattern($namePattern)
  {
    $this->namePattern = $namePattern;
  }
  
  public function getNamePattern()
  {
    return $this->namePattern;
  }
}


class_alias(AdmissionWhitelistPattern::class, 'Google_Service_BinaryAuthorization_AdmissionWhitelistPattern');
