<?php


namespace Google\Service\Compute;

class HttpHeaderOption extends \Google\Model
{
  
  public $headerName;
  
  public $headerValue;
  
  public $replace;

  
  public function setHeaderName($headerName)
  {
    $this->headerName = $headerName;
  }
  
  public function getHeaderName()
  {
    return $this->headerName;
  }
  
  public function setHeaderValue($headerValue)
  {
    $this->headerValue = $headerValue;
  }
  
  public function getHeaderValue()
  {
    return $this->headerValue;
  }
  
  public function setReplace($replace)
  {
    $this->replace = $replace;
  }
  
  public function getReplace()
  {
    return $this->replace;
  }
}


class_alias(HttpHeaderOption::class, 'Google_Service_Compute_HttpHeaderOption');
