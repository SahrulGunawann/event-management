<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DeployedIndexAuthConfigAuthProvider extends \Google\Collection
{
  protected $collection_key = 'audiences';
  
  public $allowedIssuers;
  
  public $audiences;

  
  public function setAllowedIssuers($allowedIssuers)
  {
    $this->allowedIssuers = $allowedIssuers;
  }
  
  public function getAllowedIssuers()
  {
    return $this->allowedIssuers;
  }
  
  public function setAudiences($audiences)
  {
    $this->audiences = $audiences;
  }
  
  public function getAudiences()
  {
    return $this->audiences;
  }
}


class_alias(GoogleCloudAiplatformV1DeployedIndexAuthConfigAuthProvider::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DeployedIndexAuthConfigAuthProvider');
