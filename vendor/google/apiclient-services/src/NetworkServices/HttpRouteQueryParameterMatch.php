<?php


namespace Google\Service\NetworkServices;

class HttpRouteQueryParameterMatch extends \Google\Model
{
  
  public $exactMatch;
  
  public $presentMatch;
  
  public $queryParameter;
  
  public $regexMatch;

  
  public function setExactMatch($exactMatch)
  {
    $this->exactMatch = $exactMatch;
  }
  
  public function getExactMatch()
  {
    return $this->exactMatch;
  }
  
  public function setPresentMatch($presentMatch)
  {
    $this->presentMatch = $presentMatch;
  }
  
  public function getPresentMatch()
  {
    return $this->presentMatch;
  }
  
  public function setQueryParameter($queryParameter)
  {
    $this->queryParameter = $queryParameter;
  }
  
  public function getQueryParameter()
  {
    return $this->queryParameter;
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


class_alias(HttpRouteQueryParameterMatch::class, 'Google_Service_NetworkServices_HttpRouteQueryParameterMatch');
