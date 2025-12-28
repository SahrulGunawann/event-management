<?php


namespace Google\Service\CloudSearch;

class QueryItem extends \Google\Model
{
  
  public $isSynthetic;

  
  public function setIsSynthetic($isSynthetic)
  {
    $this->isSynthetic = $isSynthetic;
  }
  
  public function getIsSynthetic()
  {
    return $this->isSynthetic;
  }
}


class_alias(QueryItem::class, 'Google_Service_CloudSearch_QueryItem');
