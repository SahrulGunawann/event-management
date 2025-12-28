<?php


namespace Google\Service\ShoppingContent;

class DatafeedsFetchNowResponse extends \Google\Model
{
  
  public $kind;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(DatafeedsFetchNowResponse::class, 'Google_Service_ShoppingContent_DatafeedsFetchNowResponse');
