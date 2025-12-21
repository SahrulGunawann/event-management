<?php


namespace Google\Service\SecurityCommandCenter;

class ListAttackPathsResponse extends \Google\Collection
{
  protected $collection_key = 'attackPaths';
  protected $attackPathsType = AttackPath::class;
  protected $attackPathsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAttackPaths($attackPaths)
  {
    $this->attackPaths = $attackPaths;
  }
  
  public function getAttackPaths()
  {
    return $this->attackPaths;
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


class_alias(ListAttackPathsResponse::class, 'Google_Service_SecurityCommandCenter_ListAttackPathsResponse');
