<?php


namespace Google\Service\Iam;

class Oidc extends \Google\Collection
{
  protected $collection_key = 'allowedAudiences';
  
  public $allowedAudiences;
  
  public $issuerUri;

  
  public function setAllowedAudiences($allowedAudiences)
  {
    $this->allowedAudiences = $allowedAudiences;
  }
  
  public function getAllowedAudiences()
  {
    return $this->allowedAudiences;
  }
  
  public function setIssuerUri($issuerUri)
  {
    $this->issuerUri = $issuerUri;
  }
  
  public function getIssuerUri()
  {
    return $this->issuerUri;
  }
}


class_alias(Oidc::class, 'Google_Service_Iam_Oidc');
