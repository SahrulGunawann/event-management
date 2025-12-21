<?php


namespace Google\Service\NetworkServices;

class HttpRouteURLRewrite extends \Google\Model
{
  
  public $hostRewrite;
  
  public $pathPrefixRewrite;

  
  public function setHostRewrite($hostRewrite)
  {
    $this->hostRewrite = $hostRewrite;
  }
  
  public function getHostRewrite()
  {
    return $this->hostRewrite;
  }
  
  public function setPathPrefixRewrite($pathPrefixRewrite)
  {
    $this->pathPrefixRewrite = $pathPrefixRewrite;
  }
  
  public function getPathPrefixRewrite()
  {
    return $this->pathPrefixRewrite;
  }
}


class_alias(HttpRouteURLRewrite::class, 'Google_Service_NetworkServices_HttpRouteURLRewrite');
