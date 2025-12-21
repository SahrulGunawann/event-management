<?php


namespace Google\Service\DataManager;

class RemoveAudienceMembersResponse extends \Google\Model
{
  
  public $requestId;

  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(RemoveAudienceMembersResponse::class, 'Google_Service_DataManager_RemoveAudienceMembersResponse');
