<?php


namespace Google\Service\ArtifactRegistry;

class UpstreamCredentials extends \Google\Model
{
  protected $usernamePasswordCredentialsType = UsernamePasswordCredentials::class;
  protected $usernamePasswordCredentialsDataType = '';

  
  public function setUsernamePasswordCredentials(UsernamePasswordCredentials $usernamePasswordCredentials)
  {
    $this->usernamePasswordCredentials = $usernamePasswordCredentials;
  }
  
  public function getUsernamePasswordCredentials()
  {
    return $this->usernamePasswordCredentials;
  }
}


class_alias(UpstreamCredentials::class, 'Google_Service_ArtifactRegistry_UpstreamCredentials');
