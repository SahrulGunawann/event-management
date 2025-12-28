<?php


namespace Google\Service\Dataproc;

class InjectSessionCredentialsRequest extends \Google\Model
{
  
  public $credentialsCiphertext;
  
  public $requestId;

  
  public function setCredentialsCiphertext($credentialsCiphertext)
  {
    $this->credentialsCiphertext = $credentialsCiphertext;
  }
  
  public function getCredentialsCiphertext()
  {
    return $this->credentialsCiphertext;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(InjectSessionCredentialsRequest::class, 'Google_Service_Dataproc_InjectSessionCredentialsRequest');
