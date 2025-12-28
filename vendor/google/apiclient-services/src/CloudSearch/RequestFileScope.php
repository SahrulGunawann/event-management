<?php


namespace Google\Service\CloudSearch;

class RequestFileScope extends \Google\Model
{
  
  public $itemId;

  
  public function setItemId($itemId)
  {
    $this->itemId = $itemId;
  }
  
  public function getItemId()
  {
    return $this->itemId;
  }
}


class_alias(RequestFileScope::class, 'Google_Service_CloudSearch_RequestFileScope');
