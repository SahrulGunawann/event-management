<?php


namespace Google\Service\SecureSourceManager;

class Check extends \Google\Model
{
  
  public $context;

  
  public function setContext($context)
  {
    $this->context = $context;
  }
  
  public function getContext()
  {
    return $this->context;
  }
}


class_alias(Check::class, 'Google_Service_SecureSourceManager_Check');
