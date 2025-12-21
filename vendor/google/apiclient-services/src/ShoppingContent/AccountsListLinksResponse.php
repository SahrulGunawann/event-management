<?php


namespace Google\Service\ShoppingContent;

class AccountsListLinksResponse extends \Google\Collection
{
  protected $collection_key = 'links';
  
  public $kind;
  protected $linksType = LinkedAccount::class;
  protected $linksDataType = 'array';
  
  public $nextPageToken;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLinks($links)
  {
    $this->links = $links;
  }
  
  public function getLinks()
  {
    return $this->links;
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


class_alias(AccountsListLinksResponse::class, 'Google_Service_ShoppingContent_AccountsListLinksResponse');
