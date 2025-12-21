<?php


namespace Google\Service\AccessContextManager;

class ClientScope extends \Google\Model
{
  protected $restrictedClientApplicationType = Application::class;
  protected $restrictedClientApplicationDataType = '';

  
  public function setRestrictedClientApplication(Application $restrictedClientApplication)
  {
    $this->restrictedClientApplication = $restrictedClientApplication;
  }
  
  public function getRestrictedClientApplication()
  {
    return $this->restrictedClientApplication;
  }
}


class_alias(ClientScope::class, 'Google_Service_AccessContextManager_ClientScope');
