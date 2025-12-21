<?php


namespace Google\Service\Dfareporting;

class MetrosListResponse extends \Google\Collection
{
  protected $collection_key = 'metros';
  
  public $kind;
  protected $metrosType = Metro::class;
  protected $metrosDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMetros($metros)
  {
    $this->metros = $metros;
  }
  
  public function getMetros()
  {
    return $this->metros;
  }
}


class_alias(MetrosListResponse::class, 'Google_Service_Dfareporting_MetrosListResponse');
