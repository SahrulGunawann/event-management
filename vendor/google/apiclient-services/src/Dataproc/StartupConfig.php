<?php


namespace Google\Service\Dataproc;

class StartupConfig extends \Google\Model
{
  
  public $requiredRegistrationFraction;

  public function setRequiredRegistrationFraction($requiredRegistrationFraction)
  {
    $this->requiredRegistrationFraction = $requiredRegistrationFraction;
  }
  public function getRequiredRegistrationFraction()
  {
    return $this->requiredRegistrationFraction;
  }
}


class_alias(StartupConfig::class, 'Google_Service_Dataproc_StartupConfig');
