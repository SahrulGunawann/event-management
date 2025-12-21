<?php


namespace Google\Service\CloudBuild;

class NotifierSecretRef extends \Google\Model
{
  
  public $secretRef;

  
  public function setSecretRef($secretRef)
  {
    $this->secretRef = $secretRef;
  }
  
  public function getSecretRef()
  {
    return $this->secretRef;
  }
}


class_alias(NotifierSecretRef::class, 'Google_Service_CloudBuild_NotifierSecretRef');
