<?php


namespace Google\Service\Dataproc;

class InjectCredentialsRequest extends \Google\Model
{
  
  public $clusterUuid;
  
  public $credentialsCiphertext;

  
  public function setClusterUuid($clusterUuid)
  {
    $this->clusterUuid = $clusterUuid;
  }
  
  public function getClusterUuid()
  {
    return $this->clusterUuid;
  }
  
  public function setCredentialsCiphertext($credentialsCiphertext)
  {
    $this->credentialsCiphertext = $credentialsCiphertext;
  }
  
  public function getCredentialsCiphertext()
  {
    return $this->credentialsCiphertext;
  }
}


class_alias(InjectCredentialsRequest::class, 'Google_Service_Dataproc_InjectCredentialsRequest');
