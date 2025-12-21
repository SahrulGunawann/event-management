<?php


namespace Google\Service\Networkconnectivity;

class NextHopVpcNetwork extends \Google\Model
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


class_alias(NextHopVpcNetwork::class, 'Google_Service_Networkconnectivity_NextHopVpcNetwork');
