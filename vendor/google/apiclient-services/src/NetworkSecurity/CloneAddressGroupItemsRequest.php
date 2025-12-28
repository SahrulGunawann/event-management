<?php


namespace Google\Service\NetworkSecurity;

class CloneAddressGroupItemsRequest extends \Google\Model
{
  
  public $requestId;
  
  public $sourceAddressGroup;

  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setSourceAddressGroup($sourceAddressGroup)
  {
    $this->sourceAddressGroup = $sourceAddressGroup;
  }
  
  public function getSourceAddressGroup()
  {
    return $this->sourceAddressGroup;
  }
}


class_alias(CloneAddressGroupItemsRequest::class, 'Google_Service_NetworkSecurity_CloneAddressGroupItemsRequest');
