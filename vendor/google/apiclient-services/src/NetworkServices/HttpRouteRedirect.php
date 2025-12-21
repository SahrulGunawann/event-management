<?php


namespace Google\Service\NetworkServices;

class HttpRouteRedirect extends \Google\Model
{
  
  public const RESPONSE_CODE_RESPONSE_CODE_UNSPECIFIED = 'RESPONSE_CODE_UNSPECIFIED';
  
  public const RESPONSE_CODE_MOVED_PERMANENTLY_DEFAULT = 'MOVED_PERMANENTLY_DEFAULT';
  
  public const RESPONSE_CODE_FOUND = 'FOUND';
  
  public const RESPONSE_CODE_SEE_OTHER = 'SEE_OTHER';
  
  public const RESPONSE_CODE_TEMPORARY_REDIRECT = 'TEMPORARY_REDIRECT';
  
  public const RESPONSE_CODE_PERMANENT_REDIRECT = 'PERMANENT_REDIRECT';
  
  public $hostRedirect;
  
  public $httpsRedirect;
  
  public $pathRedirect;
  
  public $portRedirect;
  
  public $prefixRewrite;
  
  public $responseCode;
  
  public $stripQuery;

  
  public function setHostRedirect($hostRedirect)
  {
    $this->hostRedirect = $hostRedirect;
  }
  
  public function getHostRedirect()
  {
    return $this->hostRedirect;
  }
  
  public function setHttpsRedirect($httpsRedirect)
  {
    $this->httpsRedirect = $httpsRedirect;
  }
  
  public function getHttpsRedirect()
  {
    return $this->httpsRedirect;
  }
  
  public function setPathRedirect($pathRedirect)
  {
    $this->pathRedirect = $pathRedirect;
  }
  
  public function getPathRedirect()
  {
    return $this->pathRedirect;
  }
  
  public function setPortRedirect($portRedirect)
  {
    $this->portRedirect = $portRedirect;
  }
  
  public function getPortRedirect()
  {
    return $this->portRedirect;
  }
  
  public function setPrefixRewrite($prefixRewrite)
  {
    $this->prefixRewrite = $prefixRewrite;
  }
  
  public function getPrefixRewrite()
  {
    return $this->prefixRewrite;
  }
  
  public function setResponseCode($responseCode)
  {
    $this->responseCode = $responseCode;
  }
  
  public function getResponseCode()
  {
    return $this->responseCode;
  }
  
  public function setStripQuery($stripQuery)
  {
    $this->stripQuery = $stripQuery;
  }
  
  public function getStripQuery()
  {
    return $this->stripQuery;
  }
}


class_alias(HttpRouteRedirect::class, 'Google_Service_NetworkServices_HttpRouteRedirect');
