<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaGenerateTokenResponse extends \Google\Model
{
  
  public $message;

  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaGenerateTokenResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaGenerateTokenResponse');
