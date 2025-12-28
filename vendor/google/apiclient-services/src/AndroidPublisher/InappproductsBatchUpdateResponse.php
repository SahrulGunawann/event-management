<?php


namespace Google\Service\AndroidPublisher;

class InappproductsBatchUpdateResponse extends \Google\Collection
{
  protected $collection_key = 'inappproducts';
  protected $inappproductsType = InAppProduct::class;
  protected $inappproductsDataType = 'array';

  
  public function setInappproducts($inappproducts)
  {
    $this->inappproducts = $inappproducts;
  }
  
  public function getInappproducts()
  {
    return $this->inappproducts;
  }
}


class_alias(InappproductsBatchUpdateResponse::class, 'Google_Service_AndroidPublisher_InappproductsBatchUpdateResponse');
