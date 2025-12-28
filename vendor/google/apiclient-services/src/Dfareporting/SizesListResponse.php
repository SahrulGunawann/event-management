<?php


namespace Google\Service\Dfareporting;

class SizesListResponse extends \Google\Collection
{
  protected $collection_key = 'sizes';
  
  public $kind;
  protected $sizesType = Size::class;
  protected $sizesDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setSizes($sizes)
  {
    $this->sizes = $sizes;
  }
  
  public function getSizes()
  {
    return $this->sizes;
  }
}


class_alias(SizesListResponse::class, 'Google_Service_Dfareporting_SizesListResponse');
