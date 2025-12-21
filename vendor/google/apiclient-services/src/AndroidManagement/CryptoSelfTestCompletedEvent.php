<?php


namespace Google\Service\AndroidManagement;

class CryptoSelfTestCompletedEvent extends \Google\Model
{
  
  public $success;

  
  public function setSuccess($success)
  {
    $this->success = $success;
  }
  
  public function getSuccess()
  {
    return $this->success;
  }
}


class_alias(CryptoSelfTestCompletedEvent::class, 'Google_Service_AndroidManagement_CryptoSelfTestCompletedEvent');
