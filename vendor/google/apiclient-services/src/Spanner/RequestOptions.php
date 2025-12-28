<?php


namespace Google\Service\Spanner;

class RequestOptions extends \Google\Model
{
  
  public const PRIORITY_PRIORITY_UNSPECIFIED = 'PRIORITY_UNSPECIFIED';
  
  public const PRIORITY_PRIORITY_LOW = 'PRIORITY_LOW';
  
  public const PRIORITY_PRIORITY_MEDIUM = 'PRIORITY_MEDIUM';
  
  public const PRIORITY_PRIORITY_HIGH = 'PRIORITY_HIGH';
  protected $clientContextType = ClientContext::class;
  protected $clientContextDataType = '';
  
  public $priority;
  
  public $requestTag;
  
  public $transactionTag;

  
  public function setClientContext(ClientContext $clientContext)
  {
    $this->clientContext = $clientContext;
  }
  
  public function getClientContext()
  {
    return $this->clientContext;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setRequestTag($requestTag)
  {
    $this->requestTag = $requestTag;
  }
  
  public function getRequestTag()
  {
    return $this->requestTag;
  }
  
  public function setTransactionTag($transactionTag)
  {
    $this->transactionTag = $transactionTag;
  }
  
  public function getTransactionTag()
  {
    return $this->transactionTag;
  }
}


class_alias(RequestOptions::class, 'Google_Service_Spanner_RequestOptions');
