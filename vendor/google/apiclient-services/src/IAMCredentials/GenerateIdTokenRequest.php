<?php


namespace Google\Service\IAMCredentials;

class GenerateIdTokenRequest extends \Google\Collection
{
  protected $collection_key = 'delegates';
  
  public $audience;
  
  public $delegates;
  
  public $includeEmail;
  
  public $organizationNumberIncluded;

  
  public function setAudience($audience)
  {
    $this->audience = $audience;
  }
  
  public function getAudience()
  {
    return $this->audience;
  }
  
  public function setDelegates($delegates)
  {
    $this->delegates = $delegates;
  }
  
  public function getDelegates()
  {
    return $this->delegates;
  }
  
  public function setIncludeEmail($includeEmail)
  {
    $this->includeEmail = $includeEmail;
  }
  
  public function getIncludeEmail()
  {
    return $this->includeEmail;
  }
  
  public function setOrganizationNumberIncluded($organizationNumberIncluded)
  {
    $this->organizationNumberIncluded = $organizationNumberIncluded;
  }
  
  public function getOrganizationNumberIncluded()
  {
    return $this->organizationNumberIncluded;
  }
}


class_alias(GenerateIdTokenRequest::class, 'Google_Service_IAMCredentials_GenerateIdTokenRequest');
