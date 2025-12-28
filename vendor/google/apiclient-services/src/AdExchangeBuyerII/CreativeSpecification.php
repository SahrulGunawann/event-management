<?php


namespace Google\Service\AdExchangeBuyerII;

class CreativeSpecification extends \Google\Collection
{
  protected $collection_key = 'creativeCompanionSizes';
  protected $creativeCompanionSizesType = AdSize::class;
  protected $creativeCompanionSizesDataType = 'array';
  protected $creativeSizeType = AdSize::class;
  protected $creativeSizeDataType = '';

  
  public function setCreativeCompanionSizes($creativeCompanionSizes)
  {
    $this->creativeCompanionSizes = $creativeCompanionSizes;
  }
  
  public function getCreativeCompanionSizes()
  {
    return $this->creativeCompanionSizes;
  }
  
  public function setCreativeSize(AdSize $creativeSize)
  {
    $this->creativeSize = $creativeSize;
  }
  
  public function getCreativeSize()
  {
    return $this->creativeSize;
  }
}


class_alias(CreativeSpecification::class, 'Google_Service_AdExchangeBuyerII_CreativeSpecification');
