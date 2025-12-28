<?php


namespace Google\Service\CloudSearch;

class WonderMessageMapping extends \Google\Collection
{
  protected $collection_key = 'wonderCardMessageId';
  
  public $wonderCardMessageId;

  
  public function setWonderCardMessageId($wonderCardMessageId)
  {
    $this->wonderCardMessageId = $wonderCardMessageId;
  }
  
  public function getWonderCardMessageId()
  {
    return $this->wonderCardMessageId;
  }
}


class_alias(WonderMessageMapping::class, 'Google_Service_CloudSearch_WonderMessageMapping');
