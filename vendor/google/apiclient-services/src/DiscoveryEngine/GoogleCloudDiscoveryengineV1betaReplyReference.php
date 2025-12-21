<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaReplyReference extends \Google\Model
{
  
  public $anchorText;
  
  public $end;
  
  public $start;
  
  public $uri;

  
  public function setAnchorText($anchorText)
  {
    $this->anchorText = $anchorText;
  }
  
  public function getAnchorText()
  {
    return $this->anchorText;
  }
  
  public function setEnd($end)
  {
    $this->end = $end;
  }
  
  public function getEnd()
  {
    return $this->end;
  }
  
  public function setStart($start)
  {
    $this->start = $start;
  }
  
  public function getStart()
  {
    return $this->start;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaReplyReference::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaReplyReference');
