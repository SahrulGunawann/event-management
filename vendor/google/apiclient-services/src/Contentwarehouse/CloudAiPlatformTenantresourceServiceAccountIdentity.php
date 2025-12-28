<?php


namespace Google\Service\Contentwarehouse;

class CloudAiPlatformTenantresourceServiceAccountIdentity extends \Google\Model
{
  
  public $serviceAccountEmail;
  
  public $tag;

  
  public function setServiceAccountEmail($serviceAccountEmail)
  {
    $this->serviceAccountEmail = $serviceAccountEmail;
  }
  
  public function getServiceAccountEmail()
  {
    return $this->serviceAccountEmail;
  }
  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
}


class_alias(CloudAiPlatformTenantresourceServiceAccountIdentity::class, 'Google_Service_Contentwarehouse_CloudAiPlatformTenantresourceServiceAccountIdentity');
