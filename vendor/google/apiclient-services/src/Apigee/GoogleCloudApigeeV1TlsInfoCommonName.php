<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1TlsInfoCommonName extends \Google\Model
{
  
  public $value;
  
  public $wildcardMatch;

  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
  
  public function setWildcardMatch($wildcardMatch)
  {
    $this->wildcardMatch = $wildcardMatch;
  }
  
  public function getWildcardMatch()
  {
    return $this->wildcardMatch;
  }
}


class_alias(GoogleCloudApigeeV1TlsInfoCommonName::class, 'Google_Service_Apigee_GoogleCloudApigeeV1TlsInfoCommonName');
