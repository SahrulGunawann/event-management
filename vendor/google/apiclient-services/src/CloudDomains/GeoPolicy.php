<?php


namespace Google\Service\CloudDomains;

class GeoPolicy extends \Google\Collection
{
  protected $collection_key = 'item';
  
  public $enableFencing;
  protected $itemType = GeoPolicyItem::class;
  protected $itemDataType = 'array';

  
  public function setEnableFencing($enableFencing)
  {
    $this->enableFencing = $enableFencing;
  }
  
  public function getEnableFencing()
  {
    return $this->enableFencing;
  }
  
  public function setItem($item)
  {
    $this->item = $item;
  }
  
  public function getItem()
  {
    return $this->item;
  }
}


class_alias(GeoPolicy::class, 'Google_Service_CloudDomains_GeoPolicy');
