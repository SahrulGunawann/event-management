<?php


namespace Google\Service\NetworkSecurity;

class HttpHeaderMatch extends \Google\Model
{
  
  public $headerName;
  
  public $regexMatch;

  
  public function setHeaderName($headerName)
  {
    $this->headerName = $headerName;
  }
  
  public function getHeaderName()
  {
    return $this->headerName;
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


class_alias(HttpHeaderMatch::class, 'Google_Service_NetworkSecurity_HttpHeaderMatch');
