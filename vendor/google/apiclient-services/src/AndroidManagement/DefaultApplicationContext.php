<?php


namespace Google\Service\AndroidManagement;

class DefaultApplicationContext extends \Google\Model
{
  
  public const DEFAULT_APPLICATION_SCOPE_DEFAULT_APPLICATION_SCOPE_UNSPECIFIED = 'DEFAULT_APPLICATION_SCOPE_UNSPECIFIED';
  
  public const DEFAULT_APPLICATION_SCOPE_SCOPE_FULLY_MANAGED = 'SCOPE_FULLY_MANAGED';
  
  public const DEFAULT_APPLICATION_SCOPE_SCOPE_WORK_PROFILE = 'SCOPE_WORK_PROFILE';
  
  public const DEFAULT_APPLICATION_SCOPE_SCOPE_PERSONAL_PROFILE = 'SCOPE_PERSONAL_PROFILE';
  
  public $defaultApplicationScope;

  
  public function setDefaultApplicationScope($defaultApplicationScope)
  {
    $this->defaultApplicationScope = $defaultApplicationScope;
  }
  
  public function getDefaultApplicationScope()
  {
    return $this->defaultApplicationScope;
  }
}


class_alias(DefaultApplicationContext::class, 'Google_Service_AndroidManagement_DefaultApplicationContext');
