<?php


namespace Google\Service\NetworkServices;

class GrpcRouteStatefulSessionAffinityPolicy extends \Google\Model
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


class_alias(GrpcRouteStatefulSessionAffinityPolicy::class, 'Google_Service_NetworkServices_GrpcRouteStatefulSessionAffinityPolicy');
