<?php


namespace Google\Service\Connectors;

class AuthConfigTemplate extends \Google\Collection
{
  protected $collection_key = 'configVariableTemplates';
  
  public $authType;
  protected $configVariableTemplatesType = ConfigVariableTemplate::class;
  protected $configVariableTemplatesDataType = 'array';

  
  public function setAuthType($authType)
  {
    $this->authType = $authType;
  }
  
  public function getAuthType()
  {
    return $this->authType;
  }
  
  public function setConfigVariableTemplates($configVariableTemplates)
  {
    $this->configVariableTemplates = $configVariableTemplates;
  }
  
  public function getConfigVariableTemplates()
  {
    return $this->configVariableTemplates;
  }
}


class_alias(AuthConfigTemplate::class, 'Google_Service_Connectors_AuthConfigTemplate');
