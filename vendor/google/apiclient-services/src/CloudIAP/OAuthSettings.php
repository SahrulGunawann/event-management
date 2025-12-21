<?php


namespace Google\Service\CloudIAP;

class OAuthSettings extends \Google\Collection
{
  protected $collection_key = 'programmaticClients';
  
  public $loginHint;
  
  public $programmaticClients;

  
  public function setLoginHint($loginHint)
  {
    $this->loginHint = $loginHint;
  }
  
  public function getLoginHint()
  {
    return $this->loginHint;
  }
  
  public function setProgrammaticClients($programmaticClients)
  {
    $this->programmaticClients = $programmaticClients;
  }
  
  public function getProgrammaticClients()
  {
    return $this->programmaticClients;
  }
}


class_alias(OAuthSettings::class, 'Google_Service_CloudIAP_OAuthSettings');
