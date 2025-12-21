<?php


namespace Google\Service\WorkspaceEvents;

class AgentCardSignature extends \Google\Model
{
  
  public $header;
  
  public $protected;
  
  public $signature;

  
  public function setHeader($header)
  {
    $this->header = $header;
  }
  
  public function getHeader()
  {
    return $this->header;
  }
  
  public function setProtected($protected)
  {
    $this->protected = $protected;
  }
  
  public function getProtected()
  {
    return $this->protected;
  }
  
  public function setSignature($signature)
  {
    $this->signature = $signature;
  }
  
  public function getSignature()
  {
    return $this->signature;
  }
}


class_alias(AgentCardSignature::class, 'Google_Service_WorkspaceEvents_AgentCardSignature');
