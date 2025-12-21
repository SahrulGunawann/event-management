<?php


namespace Google\Service\DeveloperConnect;

class GitProxyConfig extends \Google\Model
{
  
  public $enabled;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(GitProxyConfig::class, 'Google_Service_DeveloperConnect_GitProxyConfig');
