<?php


namespace Google\Service\ShoppingContent;

class SettlementTransactionTransaction extends \Google\Model
{
  
  public $postDate;
  
  public $type;

  
  public function setPostDate($postDate)
  {
    $this->postDate = $postDate;
  }
  
  public function getPostDate()
  {
    return $this->postDate;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(SettlementTransactionTransaction::class, 'Google_Service_ShoppingContent_SettlementTransactionTransaction');
