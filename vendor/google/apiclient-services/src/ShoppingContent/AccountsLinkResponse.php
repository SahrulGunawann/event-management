<?php


namespace Google\Service\ShoppingContent;

class AccountsLinkResponse extends \Google\Model
{
  
  public $kind;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(AccountsLinkResponse::class, 'Google_Service_ShoppingContent_AccountsLinkResponse');
