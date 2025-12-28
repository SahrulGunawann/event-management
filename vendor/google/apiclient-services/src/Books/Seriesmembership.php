<?php


namespace Google\Service\Books;

class Seriesmembership extends \Google\Collection
{
  protected $collection_key = 'member';
  
  public $kind;
  protected $memberType = Volume::class;
  protected $memberDataType = 'array';
  
  public $nextPageToken;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMember($member)
  {
    $this->member = $member;
  }
  
  public function getMember()
  {
    return $this->member;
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


class_alias(Seriesmembership::class, 'Google_Service_Books_Seriesmembership');
