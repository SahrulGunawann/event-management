<?php


namespace Google\Service\AccessContextManager;

class ListAuthorizedOrgsDescsResponse extends \Google\Collection
{
  protected $collection_key = 'authorizedOrgsDescs';
  protected $authorizedOrgsDescsType = AuthorizedOrgsDesc::class;
  protected $authorizedOrgsDescsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAuthorizedOrgsDescs($authorizedOrgsDescs)
  {
    $this->authorizedOrgsDescs = $authorizedOrgsDescs;
  }
  
  public function getAuthorizedOrgsDescs()
  {
    return $this->authorizedOrgsDescs;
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


class_alias(ListAuthorizedOrgsDescsResponse::class, 'Google_Service_AccessContextManager_ListAuthorizedOrgsDescsResponse');
