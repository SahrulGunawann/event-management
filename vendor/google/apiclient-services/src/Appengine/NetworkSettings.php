<?php


namespace Google\Service\Appengine;

class NetworkSettings extends \Google\Model
{
  
  public const INGRESS_TRAFFIC_ALLOWED_INGRESS_TRAFFIC_ALLOWED_UNSPECIFIED = 'INGRESS_TRAFFIC_ALLOWED_UNSPECIFIED';
  
  public const INGRESS_TRAFFIC_ALLOWED_INGRESS_TRAFFIC_ALLOWED_ALL = 'INGRESS_TRAFFIC_ALLOWED_ALL';
  
  public const INGRESS_TRAFFIC_ALLOWED_INGRESS_TRAFFIC_ALLOWED_INTERNAL_ONLY = 'INGRESS_TRAFFIC_ALLOWED_INTERNAL_ONLY';
  
  public const INGRESS_TRAFFIC_ALLOWED_INGRESS_TRAFFIC_ALLOWED_INTERNAL_AND_LB = 'INGRESS_TRAFFIC_ALLOWED_INTERNAL_AND_LB';
  
  public $ingressTrafficAllowed;

  
  public function setIngressTrafficAllowed($ingressTrafficAllowed)
  {
    $this->ingressTrafficAllowed = $ingressTrafficAllowed;
  }
  
  public function getIngressTrafficAllowed()
  {
    return $this->ingressTrafficAllowed;
  }
}


class_alias(NetworkSettings::class, 'Google_Service_Appengine_NetworkSettings');
