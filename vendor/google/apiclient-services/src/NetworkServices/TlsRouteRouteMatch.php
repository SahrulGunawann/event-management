<?php


namespace Google\Service\NetworkServices;

class TlsRouteRouteMatch extends \Google\Collection
{
  protected $collection_key = 'sniHost';
  
  public $alpn;
  
  public $sniHost;

  
  public function setAlpn($alpn)
  {
    $this->alpn = $alpn;
  }
  
  public function getAlpn()
  {
    return $this->alpn;
  }
  
  public function setSniHost($sniHost)
  {
    $this->sniHost = $sniHost;
  }
  
  public function getSniHost()
  {
    return $this->sniHost;
  }
}


class_alias(TlsRouteRouteMatch::class, 'Google_Service_NetworkServices_TlsRouteRouteMatch');
