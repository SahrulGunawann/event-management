<?php


namespace Google\Service\ManagedKafka;

class ListAclsResponse extends \Google\Collection
{
  protected $collection_key = 'acls';
  protected $aclsType = Acl::class;
  protected $aclsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAcls($acls)
  {
    $this->acls = $acls;
  }
  
  public function getAcls()
  {
    return $this->acls;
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


class_alias(ListAclsResponse::class, 'Google_Service_ManagedKafka_ListAclsResponse');
