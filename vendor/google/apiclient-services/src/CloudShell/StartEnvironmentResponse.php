<?php


namespace Google\Service\CloudShell;

class StartEnvironmentResponse extends \Google\Model
{
  protected $environmentType = Environment::class;
  protected $environmentDataType = '';

  
  public function setEnvironment(Environment $environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
}


class_alias(StartEnvironmentResponse::class, 'Google_Service_CloudShell_StartEnvironmentResponse');
