<?php


namespace Google\Service\CloudFilestore;

class IOPSPerGB extends \Google\Model
{
  
  public $maxReadIopsPerGb;

  
  public function setMaxReadIopsPerGb($maxReadIopsPerGb)
  {
    $this->maxReadIopsPerGb = $maxReadIopsPerGb;
  }
  
  public function getMaxReadIopsPerGb()
  {
    return $this->maxReadIopsPerGb;
  }
}


class_alias(IOPSPerGB::class, 'Google_Service_CloudFilestore_IOPSPerGB');
