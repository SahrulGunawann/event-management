<?php


namespace Google\Service\CloudSearch;

class RpcOptions extends \Google\Model
{
  protected $requestExtensionsType = MessageSet::class;
  protected $requestExtensionsDataType = '';

  
  public function setRequestExtensions(MessageSet $requestExtensions)
  {
    $this->requestExtensions = $requestExtensions;
  }
  
  public function getRequestExtensions()
  {
    return $this->requestExtensions;
  }
}


class_alias(RpcOptions::class, 'Google_Service_CloudSearch_RpcOptions');
