<?php


namespace Google\Service\Compute;

class HttpRouteAction extends \Google\Collection
{
  protected $collection_key = 'weightedBackendServices';
  protected $corsPolicyType = CorsPolicy::class;
  protected $corsPolicyDataType = '';
  protected $faultInjectionPolicyType = HttpFaultInjection::class;
  protected $faultInjectionPolicyDataType = '';
  protected $maxStreamDurationType = Duration::class;
  protected $maxStreamDurationDataType = '';
  protected $requestMirrorPolicyType = RequestMirrorPolicy::class;
  protected $requestMirrorPolicyDataType = '';
  protected $retryPolicyType = HttpRetryPolicy::class;
  protected $retryPolicyDataType = '';
  protected $timeoutType = Duration::class;
  protected $timeoutDataType = '';
  protected $urlRewriteType = UrlRewrite::class;
  protected $urlRewriteDataType = '';
  protected $weightedBackendServicesType = WeightedBackendService::class;
  protected $weightedBackendServicesDataType = 'array';

  
  public function setCorsPolicy(CorsPolicy $corsPolicy)
  {
    $this->corsPolicy = $corsPolicy;
  }
  
  public function getCorsPolicy()
  {
    return $this->corsPolicy;
  }
  
  public function setFaultInjectionPolicy(HttpFaultInjection $faultInjectionPolicy)
  {
    $this->faultInjectionPolicy = $faultInjectionPolicy;
  }
  
  public function getFaultInjectionPolicy()
  {
    return $this->faultInjectionPolicy;
  }
  
  public function setMaxStreamDuration(Duration $maxStreamDuration)
  {
    $this->maxStreamDuration = $maxStreamDuration;
  }
  
  public function getMaxStreamDuration()
  {
    return $this->maxStreamDuration;
  }
  
  public function setRequestMirrorPolicy(RequestMirrorPolicy $requestMirrorPolicy)
  {
    $this->requestMirrorPolicy = $requestMirrorPolicy;
  }
  
  public function getRequestMirrorPolicy()
  {
    return $this->requestMirrorPolicy;
  }
  
  public function setRetryPolicy(HttpRetryPolicy $retryPolicy)
  {
    $this->retryPolicy = $retryPolicy;
  }
  
  public function getRetryPolicy()
  {
    return $this->retryPolicy;
  }
  
  public function setTimeout(Duration $timeout)
  {
    $this->timeout = $timeout;
  }
  
  public function getTimeout()
  {
    return $this->timeout;
  }
  
  public function setUrlRewrite(UrlRewrite $urlRewrite)
  {
    $this->urlRewrite = $urlRewrite;
  }
  
  public function getUrlRewrite()
  {
    return $this->urlRewrite;
  }
  
  public function setWeightedBackendServices($weightedBackendServices)
  {
    $this->weightedBackendServices = $weightedBackendServices;
  }
  
  public function getWeightedBackendServices()
  {
    return $this->weightedBackendServices;
  }
}


class_alias(HttpRouteAction::class, 'Google_Service_Compute_HttpRouteAction');
