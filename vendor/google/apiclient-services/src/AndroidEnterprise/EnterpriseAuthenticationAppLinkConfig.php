<?php


namespace Google\Service\AndroidEnterprise;

class EnterpriseAuthenticationAppLinkConfig extends \Google\Model
{
  
  public $uri;

  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(EnterpriseAuthenticationAppLinkConfig::class, 'Google_Service_AndroidEnterprise_EnterpriseAuthenticationAppLinkConfig');
