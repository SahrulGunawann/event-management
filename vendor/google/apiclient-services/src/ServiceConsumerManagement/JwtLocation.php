<?php


namespace Google\Service\ServiceConsumerManagement;

class JwtLocation extends \Google\Model
{
  
  public $cookie;
  
  public $header;
  
  public $query;
  
  public $valuePrefix;

  
  public function setCookie($cookie)
  {
    $this->cookie = $cookie;
  }
  
  public function getCookie()
  {
    return $this->cookie;
  }
  
  public function setHeader($header)
  {
    $this->header = $header;
  }
  
  public function getHeader()
  {
    return $this->header;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setValuePrefix($valuePrefix)
  {
    $this->valuePrefix = $valuePrefix;
  }
  
  public function getValuePrefix()
  {
    return $this->valuePrefix;
  }
}


class_alias(JwtLocation::class, 'Google_Service_ServiceConsumerManagement_JwtLocation');
