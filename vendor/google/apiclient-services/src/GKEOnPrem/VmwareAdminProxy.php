<?php


namespace Google\Service\GKEOnPrem;

class VmwareAdminProxy extends \Google\Model
{
  
  public $noProxy;
  
  public $url;

  
  public function setNoProxy($noProxy)
  {
    $this->noProxy = $noProxy;
  }
  
  public function getNoProxy()
  {
    return $this->noProxy;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(VmwareAdminProxy::class, 'Google_Service_GKEOnPrem_VmwareAdminProxy');
