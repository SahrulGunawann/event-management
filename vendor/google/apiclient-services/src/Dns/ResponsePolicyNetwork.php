<?php


namespace Google\Service\Dns;

class ResponsePolicyNetwork extends \Google\Model
{
  
  public $kind;
  
  public $networkUrl;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNetworkUrl($networkUrl)
  {
    $this->networkUrl = $networkUrl;
  }
  
  public function getNetworkUrl()
  {
    return $this->networkUrl;
  }
}


class_alias(ResponsePolicyNetwork::class, 'Google_Service_Dns_ResponsePolicyNetwork');
