<?php


namespace Google\Service\Connectors;

class ListEntitiesWithACLsResponse extends \Google\Collection
{
  protected $collection_key = 'entitiesWithAcl';
  protected $entitiesWithAclType = EntityWithACL::class;
  protected $entitiesWithAclDataType = 'array';
  
  public $nextPageToken;

  
  public function setEntitiesWithAcl($entitiesWithAcl)
  {
    $this->entitiesWithAcl = $entitiesWithAcl;
  }
  
  public function getEntitiesWithAcl()
  {
    return $this->entitiesWithAcl;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListEntitiesWithACLsResponse::class, 'Google_Service_Connectors_ListEntitiesWithACLsResponse');
