<?php


namespace Google\Service\VMwareEngine;

class GrantDnsBindPermissionRequest extends \Google\Model
{
  protected $principalType = Principal::class;
  protected $principalDataType = '';
  
  public $requestId;

  
  public function setPrincipal(Principal $principal)
  {
    $this->principal = $principal;
  }
  
  public function getPrincipal()
  {
    return $this->principal;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(GrantDnsBindPermissionRequest::class, 'Google_Service_VMwareEngine_GrantDnsBindPermissionRequest');
