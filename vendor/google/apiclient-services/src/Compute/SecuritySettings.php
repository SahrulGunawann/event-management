<?php


namespace Google\Service\Compute;

class SecuritySettings extends \Google\Collection
{
  protected $collection_key = 'subjectAltNames';
  protected $awsV4AuthenticationType = AWSV4Signature::class;
  protected $awsV4AuthenticationDataType = '';
  
  public $clientTlsPolicy;
  
  public $subjectAltNames;

  
  public function setAwsV4Authentication(AWSV4Signature $awsV4Authentication)
  {
    $this->awsV4Authentication = $awsV4Authentication;
  }
  
  public function getAwsV4Authentication()
  {
    return $this->awsV4Authentication;
  }
  
  public function setClientTlsPolicy($clientTlsPolicy)
  {
    $this->clientTlsPolicy = $clientTlsPolicy;
  }
  
  public function getClientTlsPolicy()
  {
    return $this->clientTlsPolicy;
  }
  
  public function setSubjectAltNames($subjectAltNames)
  {
    $this->subjectAltNames = $subjectAltNames;
  }
  
  public function getSubjectAltNames()
  {
    return $this->subjectAltNames;
  }
}


class_alias(SecuritySettings::class, 'Google_Service_Compute_SecuritySettings');
