<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListSecurityActionsResponse extends \Google\Collection
{
  protected $collection_key = 'securityActions';
  
  public $nextPageToken;
  protected $securityActionsType = GoogleCloudApigeeV1SecurityAction::class;
  protected $securityActionsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSecurityActions($securityActions)
  {
    $this->securityActions = $securityActions;
  }
  
  public function getSecurityActions()
  {
    return $this->securityActions;
  }
}


class_alias(GoogleCloudApigeeV1ListSecurityActionsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListSecurityActionsResponse');
