<?php


namespace Google\Service\CloudIAP;

class CorsSettings extends \Google\Model
{
  
  public $allowHttpOptions;

  
  public function setAllowHttpOptions($allowHttpOptions)
  {
    $this->allowHttpOptions = $allowHttpOptions;
  }
  
  public function getAllowHttpOptions()
  {
    return $this->allowHttpOptions;
  }
}


class_alias(CorsSettings::class, 'Google_Service_CloudIAP_CorsSettings');
