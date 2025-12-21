<?php


namespace Google\Service\CloudDomains;

class WrrPolicy extends \Google\Collection
{
  protected $collection_key = 'item';
  protected $itemType = WrrPolicyItem::class;
  protected $itemDataType = 'array';

  
  public function setItem($item)
  {
    $this->item = $item;
  }
  
  public function getItem()
  {
    return $this->item;
  }
}


class_alias(WrrPolicy::class, 'Google_Service_CloudDomains_WrrPolicy');
