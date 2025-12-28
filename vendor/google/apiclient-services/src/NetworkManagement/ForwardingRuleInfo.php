<?php


namespace Google\Service\NetworkManagement;

class ForwardingRuleInfo extends \Google\Model
{
  
  public $displayName;
  
  public $loadBalancerName;
  
  public $matchedPortRange;
  
  public $matchedProtocol;
  
  public $networkUri;
  
  public $pscGoogleApiTarget;
  
  public $pscServiceAttachmentUri;
  
  public $region;
  
  public $target;
  
  public $uri;
  
  public $vip;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setLoadBalancerName($loadBalancerName)
  {
    $this->loadBalancerName = $loadBalancerName;
  }
  
  public function getLoadBalancerName()
  {
    return $this->loadBalancerName;
  }
  
  public function setMatchedPortRange($matchedPortRange)
  {
    $this->matchedPortRange = $matchedPortRange;
  }
  
  public function getMatchedPortRange()
  {
    return $this->matchedPortRange;
  }
  
  public function setMatchedProtocol($matchedProtocol)
  {
    $this->matchedProtocol = $matchedProtocol;
  }
  
  public function getMatchedProtocol()
  {
    return $this->matchedProtocol;
  }
  
  public function setNetworkUri($networkUri)
  {
    $this->networkUri = $networkUri;
  }
  
  public function getNetworkUri()
  {
    return $this->networkUri;
  }
  
  public function setPscGoogleApiTarget($pscGoogleApiTarget)
  {
    $this->pscGoogleApiTarget = $pscGoogleApiTarget;
  }
  
  public function getPscGoogleApiTarget()
  {
    return $this->pscGoogleApiTarget;
  }
  
  public function setPscServiceAttachmentUri($pscServiceAttachmentUri)
  {
    $this->pscServiceAttachmentUri = $pscServiceAttachmentUri;
  }
  
  public function getPscServiceAttachmentUri()
  {
    return $this->pscServiceAttachmentUri;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setTarget($target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
  
  public function setVip($vip)
  {
    $this->vip = $vip;
  }
  
  public function getVip()
  {
    return $this->vip;
  }
}


class_alias(ForwardingRuleInfo::class, 'Google_Service_NetworkManagement_ForwardingRuleInfo');
