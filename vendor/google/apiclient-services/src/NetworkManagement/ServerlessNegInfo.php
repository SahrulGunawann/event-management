<?php


namespace Google\Service\NetworkManagement;

class ServerlessNegInfo extends \Google\Model
{
  
  public $negUri;

  
  public function setNegUri($negUri)
  {
    $this->negUri = $negUri;
  }
  
  public function getNegUri()
  {
    return $this->negUri;
  }
}


class_alias(ServerlessNegInfo::class, 'Google_Service_NetworkManagement_ServerlessNegInfo');
