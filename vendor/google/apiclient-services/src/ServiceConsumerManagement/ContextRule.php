<?php


namespace Google\Service\ServiceConsumerManagement;

class ContextRule extends \Google\Collection
{
  protected $collection_key = 'requested';
  
  public $allowedRequestExtensions;
  
  public $allowedResponseExtensions;
  
  public $provided;
  
  public $requested;
  
  public $selector;

  
  public function setAllowedRequestExtensions($allowedRequestExtensions)
  {
    $this->allowedRequestExtensions = $allowedRequestExtensions;
  }
  
  public function getAllowedRequestExtensions()
  {
    return $this->allowedRequestExtensions;
  }
  
  public function setAllowedResponseExtensions($allowedResponseExtensions)
  {
    $this->allowedResponseExtensions = $allowedResponseExtensions;
  }
  
  public function getAllowedResponseExtensions()
  {
    return $this->allowedResponseExtensions;
  }
  
  public function setProvided($provided)
  {
    $this->provided = $provided;
  }
  
  public function getProvided()
  {
    return $this->provided;
  }
  
  public function setRequested($requested)
  {
    $this->requested = $requested;
  }
  
  public function getRequested()
  {
    return $this->requested;
  }
  
  public function setSelector($selector)
  {
    $this->selector = $selector;
  }
  
  public function getSelector()
  {
    return $this->selector;
  }
}


class_alias(ContextRule::class, 'Google_Service_ServiceConsumerManagement_ContextRule');
