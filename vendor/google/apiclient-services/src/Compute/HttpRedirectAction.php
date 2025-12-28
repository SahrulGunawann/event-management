<?php


namespace Google\Service\Compute;

class HttpRedirectAction extends \Google\Model
{
  
  public const REDIRECT_RESPONSE_CODE_FOUND = 'FOUND';
  
  public const REDIRECT_RESPONSE_CODE_MOVED_PERMANENTLY_DEFAULT = 'MOVED_PERMANENTLY_DEFAULT';
  
  public const REDIRECT_RESPONSE_CODE_PERMANENT_REDIRECT = 'PERMANENT_REDIRECT';
  
  public const REDIRECT_RESPONSE_CODE_SEE_OTHER = 'SEE_OTHER';
  
  public const REDIRECT_RESPONSE_CODE_TEMPORARY_REDIRECT = 'TEMPORARY_REDIRECT';
  
  public $hostRedirect;
  
  public $httpsRedirect;
  
  public $pathRedirect;
  
  public $prefixRedirect;
  
  public $redirectResponseCode;
  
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
  
  public function setPrefixRedirect($prefixRedirect)
  {
    $this->prefixRedirect = $prefixRedirect;
  }
  
  public function getPrefixRedirect()
  {
    return $this->prefixRedirect;
  }
  
  public function setRedirectResponseCode($redirectResponseCode)
  {
    $this->redirectResponseCode = $redirectResponseCode;
  }
  
  public function getRedirectResponseCode()
  {
    return $this->redirectResponseCode;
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


class_alias(HttpRedirectAction::class, 'Google_Service_Compute_HttpRedirectAction');
