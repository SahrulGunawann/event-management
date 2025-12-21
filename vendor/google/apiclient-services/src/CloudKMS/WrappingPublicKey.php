<?php


namespace Google\Service\CloudKMS;

class WrappingPublicKey extends \Google\Model
{
  
  public $pem;

  
  public function setPem($pem)
  {
    $this->pem = $pem;
  }
  
  public function getPem()
  {
    return $this->pem;
  }
}


class_alias(WrappingPublicKey::class, 'Google_Service_CloudKMS_WrappingPublicKey');
