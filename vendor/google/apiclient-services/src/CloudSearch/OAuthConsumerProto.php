<?php


namespace Google\Service\CloudSearch;

class OAuthConsumerProto extends \Google\Model
{
  
  public $domain;

  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
}


class_alias(OAuthConsumerProto::class, 'Google_Service_CloudSearch_OAuthConsumerProto');
