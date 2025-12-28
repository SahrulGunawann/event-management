<?php


namespace Google\Service\CloudIAP;

class ListBrandsResponse extends \Google\Collection
{
  protected $collection_key = 'brands';
  protected $brandsType = Brand::class;
  protected $brandsDataType = 'array';

  
  public function setBrands($brands)
  {
    $this->brands = $brands;
  }
  
  public function getBrands()
  {
    return $this->brands;
  }
}


class_alias(ListBrandsResponse::class, 'Google_Service_CloudIAP_ListBrandsResponse');
