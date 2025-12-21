<?php


namespace Google\Service\Config;

class Statefile extends \Google\Model
{
  
  public $signedUri;

  
  public function setSignedUri($signedUri)
  {
    $this->signedUri = $signedUri;
  }
  
  public function getSignedUri()
  {
    return $this->signedUri;
  }
}


class_alias(Statefile::class, 'Google_Service_Config_Statefile');
