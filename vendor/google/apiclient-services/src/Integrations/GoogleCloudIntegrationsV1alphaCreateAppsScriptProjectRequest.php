<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaCreateAppsScriptProjectRequest extends \Google\Model
{
  
  public $appsScriptProject;
  
  public $authConfigId;

  
  public function setAppsScriptProject($appsScriptProject)
  {
    $this->appsScriptProject = $appsScriptProject;
  }
  
  public function getAppsScriptProject()
  {
    return $this->appsScriptProject;
  }
  
  public function setAuthConfigId($authConfigId)
  {
    $this->authConfigId = $authConfigId;
  }
  
  public function getAuthConfigId()
  {
    return $this->authConfigId;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaCreateAppsScriptProjectRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaCreateAppsScriptProjectRequest');
