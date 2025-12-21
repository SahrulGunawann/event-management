<?php


namespace Google\Service\DataManager;

class IngestAudienceMembersResponse extends \Google\Model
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


class_alias(IngestAudienceMembersResponse::class, 'Google_Service_DataManager_IngestAudienceMembersResponse');
