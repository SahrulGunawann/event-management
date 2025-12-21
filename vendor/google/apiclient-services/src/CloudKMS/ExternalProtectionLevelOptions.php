<?php


namespace Google\Service\CloudKMS;

class ExternalProtectionLevelOptions extends \Google\Model
{
  
  public $ekmConnectionKeyPath;
  
  public $externalKeyUri;

  
  public function setEkmConnectionKeyPath($ekmConnectionKeyPath)
  {
    $this->ekmConnectionKeyPath = $ekmConnectionKeyPath;
  }
  
  public function getEkmConnectionKeyPath()
  {
    return $this->ekmConnectionKeyPath;
  }
  
  public function setExternalKeyUri($externalKeyUri)
  {
    $this->externalKeyUri = $externalKeyUri;
  }
  
  public function getExternalKeyUri()
  {
    return $this->externalKeyUri;
  }
}


class_alias(ExternalProtectionLevelOptions::class, 'Google_Service_CloudKMS_ExternalProtectionLevelOptions');
