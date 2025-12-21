<?php


namespace Google\Service\Drive;

class GeneratedIds extends \Google\Collection
{
  protected $collection_key = 'ids';
  
  public $ids;
  
  public $kind;
  
  public $space;

  
  public function setIds($ids)
  {
    $this->ids = $ids;
  }
  
  public function getIds()
  {
    return $this->ids;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setSpace($space)
  {
    $this->space = $space;
  }
  
  public function getSpace()
  {
    return $this->space;
  }
}


class_alias(GeneratedIds::class, 'Google_Service_Drive_GeneratedIds');
