<?php


namespace Google\Service\Compute;

class HttpHeaderAction extends \Google\Collection
{
  protected $collection_key = 'responseHeadersToRemove';
  protected $requestHeadersToAddType = HttpHeaderOption::class;
  protected $requestHeadersToAddDataType = 'array';
  
  public $requestHeadersToRemove;
  protected $responseHeadersToAddType = HttpHeaderOption::class;
  protected $responseHeadersToAddDataType = 'array';
  
  public $responseHeadersToRemove;

  
  public function setRequestHeadersToAdd($requestHeadersToAdd)
  {
    $this->requestHeadersToAdd = $requestHeadersToAdd;
  }
  
  public function getRequestHeadersToAdd()
  {
    return $this->requestHeadersToAdd;
  }
  
  public function setRequestHeadersToRemove($requestHeadersToRemove)
  {
    $this->requestHeadersToRemove = $requestHeadersToRemove;
  }
  
  public function getRequestHeadersToRemove()
  {
    return $this->requestHeadersToRemove;
  }
  
  public function setResponseHeadersToAdd($responseHeadersToAdd)
  {
    $this->responseHeadersToAdd = $responseHeadersToAdd;
  }
  
  public function getResponseHeadersToAdd()
  {
    return $this->responseHeadersToAdd;
  }
  
  public function setResponseHeadersToRemove($responseHeadersToRemove)
  {
    $this->responseHeadersToRemove = $responseHeadersToRemove;
  }
  
  public function getResponseHeadersToRemove()
  {
    return $this->responseHeadersToRemove;
  }
}


class_alias(HttpHeaderAction::class, 'Google_Service_Compute_HttpHeaderAction');
