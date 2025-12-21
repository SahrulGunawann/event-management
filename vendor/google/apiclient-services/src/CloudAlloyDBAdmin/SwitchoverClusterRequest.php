<?php


namespace Google\Service\CloudAlloyDBAdmin;

class SwitchoverClusterRequest extends \Google\Model
{
  
  public $requestId;
  
  public $validateOnly;

  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(SwitchoverClusterRequest::class, 'Google_Service_CloudAlloyDBAdmin_SwitchoverClusterRequest');
