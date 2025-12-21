<?php


namespace Google\Service\Chromewebstore;

class PublishItemResponse extends \Google\Model
{
  
  public const STATE_ITEM_STATE_UNSPECIFIED = 'ITEM_STATE_UNSPECIFIED';
  
  public const STATE_PENDING_REVIEW = 'PENDING_REVIEW';
  
  public const STATE_STAGED = 'STAGED';
  
  public const STATE_PUBLISHED = 'PUBLISHED';
  
  public const STATE_PUBLISHED_TO_TESTERS = 'PUBLISHED_TO_TESTERS';
  
  public const STATE_REJECTED = 'REJECTED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public $itemId;
  
  public $name;
  
  public $state;

  
  public function setItemId($itemId)
  {
    $this->itemId = $itemId;
  }
  
  public function getItemId()
  {
    return $this->itemId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(PublishItemResponse::class, 'Google_Service_Chromewebstore_PublishItemResponse');
