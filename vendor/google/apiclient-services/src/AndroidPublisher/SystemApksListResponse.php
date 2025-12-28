<?php


namespace Google\Service\AndroidPublisher;

class SystemApksListResponse extends \Google\Collection
{
  protected $collection_key = 'variants';
  protected $variantsType = Variant::class;
  protected $variantsDataType = 'array';

  
  public function setVariants($variants)
  {
    $this->variants = $variants;
  }
  
  public function getVariants()
  {
    return $this->variants;
  }
}


class_alias(SystemApksListResponse::class, 'Google_Service_AndroidPublisher_SystemApksListResponse');
