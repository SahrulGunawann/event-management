<?php


namespace Google\Service\Compute;

class RequestMirrorPolicy extends \Google\Model
{
  
  public $backendService;
  
  public $mirrorPercent;

  
  public function setBackendService($backendService)
  {
    $this->backendService = $backendService;
  }
  
  public function getBackendService()
  {
    return $this->backendService;
  }
  public function setMirrorPercent($mirrorPercent)
  {
    $this->mirrorPercent = $mirrorPercent;
  }
  public function getMirrorPercent()
  {
    return $this->mirrorPercent;
  }
}


class_alias(RequestMirrorPolicy::class, 'Google_Service_Compute_RequestMirrorPolicy');
