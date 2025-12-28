<?php


namespace Google\Service\Merchant;

class ReviewLink extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_SINGLETON = 'SINGLETON';
  
  public const TYPE_GROUP = 'GROUP';
  
  public $link;
  
  public $type;

  
  public function setLink($link)
  {
    $this->link = $link;
  }
  
  public function getLink()
  {
    return $this->link;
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


class_alias(ReviewLink::class, 'Google_Service_Merchant_ReviewLink');
