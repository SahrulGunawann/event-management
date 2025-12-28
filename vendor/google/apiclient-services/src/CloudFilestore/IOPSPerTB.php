<?php


namespace Google\Service\CloudFilestore;

class IOPSPerTB extends \Google\Model
{
  
  public $maxIopsPerTb;

  
  public function setMaxIopsPerTb($maxIopsPerTb)
  {
    $this->maxIopsPerTb = $maxIopsPerTb;
  }
  
  public function getMaxIopsPerTb()
  {
    return $this->maxIopsPerTb;
  }
}


class_alias(IOPSPerTB::class, 'Google_Service_CloudFilestore_IOPSPerTB');
