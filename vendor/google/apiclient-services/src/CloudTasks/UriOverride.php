<?php


namespace Google\Service\CloudTasks;

class UriOverride extends \Google\Model
{
  
  public const SCHEME_SCHEME_UNSPECIFIED = 'SCHEME_UNSPECIFIED';
  
  public const SCHEME_HTTP = 'HTTP';
  
  public const SCHEME_HTTPS = 'HTTPS';
  
  public const URI_OVERRIDE_ENFORCE_MODE_URI_OVERRIDE_ENFORCE_MODE_UNSPECIFIED = 'URI_OVERRIDE_ENFORCE_MODE_UNSPECIFIED';
  
  public const URI_OVERRIDE_ENFORCE_MODE_IF_NOT_EXISTS = 'IF_NOT_EXISTS';
  
  public const URI_OVERRIDE_ENFORCE_MODE_ALWAYS = 'ALWAYS';
  
  public $host;
  protected $pathOverrideType = PathOverride::class;
  protected $pathOverrideDataType = '';
  
  public $port;
  protected $queryOverrideType = QueryOverride::class;
  protected $queryOverrideDataType = '';
  
  public $scheme;
  
  public $uriOverrideEnforceMode;

  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setPathOverride(PathOverride $pathOverride)
  {
    $this->pathOverride = $pathOverride;
  }
  
  public function getPathOverride()
  {
    return $this->pathOverride;
  }
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
  
  public function setQueryOverride(QueryOverride $queryOverride)
  {
    $this->queryOverride = $queryOverride;
  }
  
  public function getQueryOverride()
  {
    return $this->queryOverride;
  }
  
  public function setScheme($scheme)
  {
    $this->scheme = $scheme;
  }
  
  public function getScheme()
  {
    return $this->scheme;
  }
  
  public function setUriOverrideEnforceMode($uriOverrideEnforceMode)
  {
    $this->uriOverrideEnforceMode = $uriOverrideEnforceMode;
  }
  
  public function getUriOverrideEnforceMode()
  {
    return $this->uriOverrideEnforceMode;
  }
}


class_alias(UriOverride::class, 'Google_Service_CloudTasks_UriOverride');
