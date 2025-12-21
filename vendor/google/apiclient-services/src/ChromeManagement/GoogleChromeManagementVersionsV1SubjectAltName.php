<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1SubjectAltName extends \Google\Model
{
  
  public const TYPE_SUBJECT_ALT_NAME_TYPE_UNSPECIFIED = 'SUBJECT_ALT_NAME_TYPE_UNSPECIFIED';
  
  public const TYPE_RFC822_NAME = 'RFC822_NAME';
  
  public const TYPE_DNS_NAME = 'DNS_NAME';
  
  public const TYPE_OTHER_NAME_USER_PRINCIPAL_NAME = 'OTHER_NAME_USER_PRINCIPAL_NAME';
  
  public const TYPE_UNIFORM_RESOURCE_IDENTIFIER = 'UNIFORM_RESOURCE_IDENTIFIER';
  
  public $type;
  
  public $value;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleChromeManagementVersionsV1SubjectAltName::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1SubjectAltName');
