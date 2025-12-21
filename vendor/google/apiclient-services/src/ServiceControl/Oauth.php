<?php


namespace Google\Service\ServiceControl;

class Oauth extends \Google\Model
{
  
  public $clientId;

  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
}


class_alias(Oauth::class, 'Google_Service_ServiceControl_Oauth');
