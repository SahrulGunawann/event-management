<?php


namespace Google\Service\Walletobjects;

class ActivationOptions extends \Google\Model
{
  
  public $activationUrl;
  
  public $allowReactivation;

  
  public function setActivationUrl($activationUrl)
  {
    $this->activationUrl = $activationUrl;
  }
  
  public function getActivationUrl()
  {
    return $this->activationUrl;
  }
  
  public function setAllowReactivation($allowReactivation)
  {
    $this->allowReactivation = $allowReactivation;
  }
  
  public function getAllowReactivation()
  {
    return $this->allowReactivation;
  }
}


class_alias(ActivationOptions::class, 'Google_Service_Walletobjects_ActivationOptions');
