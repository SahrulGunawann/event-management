<?php


namespace Google\Service\CloudSearch;

class BroadcastAccess extends \Google\Model
{
  
  public $accessPolicy;
  
  public $viewUrl;

  
  public function setAccessPolicy($accessPolicy)
  {
    $this->accessPolicy = $accessPolicy;
  }
  
  public function getAccessPolicy()
  {
    return $this->accessPolicy;
  }
  
  public function setViewUrl($viewUrl)
  {
    $this->viewUrl = $viewUrl;
  }
  
  public function getViewUrl()
  {
    return $this->viewUrl;
  }
}


class_alias(BroadcastAccess::class, 'Google_Service_CloudSearch_BroadcastAccess');
