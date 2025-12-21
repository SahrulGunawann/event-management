<?php


namespace Google\Service\AIPlatformNotebooks;

class GenerateAccessTokenRequest extends \Google\Model
{
  
  public $vmToken;

  
  public function setVmToken($vmToken)
  {
    $this->vmToken = $vmToken;
  }
  
  public function getVmToken()
  {
    return $this->vmToken;
  }
}


class_alias(GenerateAccessTokenRequest::class, 'Google_Service_AIPlatformNotebooks_GenerateAccessTokenRequest');
