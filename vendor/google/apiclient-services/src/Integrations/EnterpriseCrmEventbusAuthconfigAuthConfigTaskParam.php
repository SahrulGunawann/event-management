<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusAuthconfigAuthConfigTaskParam extends \Google\Collection
{
  protected $collection_key = 'allowedCredentialTypes';
  
  public $allowedCredentialTypes;
  
  public $allowedServiceAccountInContext;
  
  public $authConfigId;
  
  public $scope;
  
  public $useServiceAccountInContext;

  
  public function setAllowedCredentialTypes($allowedCredentialTypes)
  {
    $this->allowedCredentialTypes = $allowedCredentialTypes;
  }
  
  public function getAllowedCredentialTypes()
  {
    return $this->allowedCredentialTypes;
  }
  
  public function setAllowedServiceAccountInContext($allowedServiceAccountInContext)
  {
    $this->allowedServiceAccountInContext = $allowedServiceAccountInContext;
  }
  
  public function getAllowedServiceAccountInContext()
  {
    return $this->allowedServiceAccountInContext;
  }
  
  public function setAuthConfigId($authConfigId)
  {
    $this->authConfigId = $authConfigId;
  }
  
  public function getAuthConfigId()
  {
    return $this->authConfigId;
  }
  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
  
  public function setUseServiceAccountInContext($useServiceAccountInContext)
  {
    $this->useServiceAccountInContext = $useServiceAccountInContext;
  }
  
  public function getUseServiceAccountInContext()
  {
    return $this->useServiceAccountInContext;
  }
}


class_alias(EnterpriseCrmEventbusAuthconfigAuthConfigTaskParam::class, 'Google_Service_Integrations_EnterpriseCrmEventbusAuthconfigAuthConfigTaskParam');
