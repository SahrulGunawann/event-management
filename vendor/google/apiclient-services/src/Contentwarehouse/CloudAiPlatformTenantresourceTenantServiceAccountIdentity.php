<?php


namespace Google\Service\Contentwarehouse;

class CloudAiPlatformTenantresourceTenantServiceAccountIdentity extends \Google\Model
{
  
  public $serviceAccountEmail;
  
  public $serviceName;

  
  public function setServiceAccountEmail($serviceAccountEmail)
  {
    $this->serviceAccountEmail = $serviceAccountEmail;
  }
  
  public function getServiceAccountEmail()
  {
    return $this->serviceAccountEmail;
  }
  
  public function setServiceName($serviceName)
  {
    $this->serviceName = $serviceName;
  }
  
  public function getServiceName()
  {
    return $this->serviceName;
  }
}


class_alias(CloudAiPlatformTenantresourceTenantServiceAccountIdentity::class, 'Google_Service_Contentwarehouse_CloudAiPlatformTenantresourceTenantServiceAccountIdentity');
