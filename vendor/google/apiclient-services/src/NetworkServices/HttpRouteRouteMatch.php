<?php


namespace Google\Service\NetworkServices;

class HttpRouteRouteMatch extends \Google\Collection
{
  protected $collection_key = 'queryParameters';
  
  public $fullPathMatch;
  protected $headersType = HttpRouteHeaderMatch::class;
  protected $headersDataType = 'array';
  
  public $ignoreCase;
  
  public $prefixMatch;
  protected $queryParametersType = HttpRouteQueryParameterMatch::class;
  protected $queryParametersDataType = 'array';
  
  public $regexMatch;

  
  public function setFullPathMatch($fullPathMatch)
  {
    $this->fullPathMatch = $fullPathMatch;
  }
  
  public function getFullPathMatch()
  {
    return $this->fullPathMatch;
  }
  
  public function setHeaders($headers)
  {
    $this->headers = $headers;
  }
  
  public function getHeaders()
  {
    return $this->headers;
  }
  
  public function setIgnoreCase($ignoreCase)
  {
    $this->ignoreCase = $ignoreCase;
  }
  
  public function getIgnoreCase()
  {
    return $this->ignoreCase;
  }
  
  public function setPrefixMatch($prefixMatch)
  {
    $this->prefixMatch = $prefixMatch;
  }
  
  public function getPrefixMatch()
  {
    return $this->prefixMatch;
  }
  
  public function setQueryParameters($queryParameters)
  {
    $this->queryParameters = $queryParameters;
  }
  
  public function getQueryParameters()
  {
    return $this->queryParameters;
  }
  
  public function setRegexMatch($regexMatch)
  {
    $this->regexMatch = $regexMatch;
  }
  
  public function getRegexMatch()
  {
    return $this->regexMatch;
  }
}


class_alias(HttpRouteRouteMatch::class, 'Google_Service_NetworkServices_HttpRouteRouteMatch');
