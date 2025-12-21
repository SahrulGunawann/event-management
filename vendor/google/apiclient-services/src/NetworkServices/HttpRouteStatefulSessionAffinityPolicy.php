<?php


namespace Google\Service\NetworkServices;

class HttpRouteStatefulSessionAffinityPolicy extends \Google\Model
{
  
  public $cookieTtl;

  
  public function setCookieTtl($cookieTtl)
  {
    $this->cookieTtl = $cookieTtl;
  }
  
  public function getCookieTtl()
  {
    return $this->cookieTtl;
  }
}


class_alias(HttpRouteStatefulSessionAffinityPolicy::class, 'Google_Service_NetworkServices_HttpRouteStatefulSessionAffinityPolicy');
