<?php


namespace Google\Service\AndroidManagement;

class ManagedConfigurationTemplate extends \Google\Model
{
  
  public $configurationVariables;
  
  public $templateId;

  
  public function setConfigurationVariables($configurationVariables)
  {
    $this->configurationVariables = $configurationVariables;
  }
  
  public function getConfigurationVariables()
  {
    return $this->configurationVariables;
  }
  
  public function setTemplateId($templateId)
  {
    $this->templateId = $templateId;
  }
  
  public function getTemplateId()
  {
    return $this->templateId;
  }
}


class_alias(ManagedConfigurationTemplate::class, 'Google_Service_AndroidManagement_ManagedConfigurationTemplate');
