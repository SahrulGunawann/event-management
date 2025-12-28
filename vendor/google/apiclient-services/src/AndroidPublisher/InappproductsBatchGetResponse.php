<?php


namespace Google\Service\AndroidPublisher;

class InappproductsBatchGetResponse extends \Google\Collection
{
  protected $collection_key = 'inappproduct';
  protected $inappproductType = InAppProduct::class;
  protected $inappproductDataType = 'array';

  
  public function setInappproduct($inappproduct)
  {
    $this->inappproduct = $inappproduct;
  }
  
  public function getInappproduct()
  {
    return $this->inappproduct;
  }
}


class_alias(InappproductsBatchGetResponse::class, 'Google_Service_AndroidPublisher_InappproductsBatchGetResponse');
