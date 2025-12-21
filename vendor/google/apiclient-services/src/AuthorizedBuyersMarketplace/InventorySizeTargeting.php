<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class InventorySizeTargeting extends \Google\Collection
{
  protected $collection_key = 'targetedInventorySizes';
  protected $excludedInventorySizesType = AdSize::class;
  protected $excludedInventorySizesDataType = 'array';
  protected $targetedInventorySizesType = AdSize::class;
  protected $targetedInventorySizesDataType = 'array';

  
  public function setExcludedInventorySizes($excludedInventorySizes)
  {
    $this->excludedInventorySizes = $excludedInventorySizes;
  }
  
  public function getExcludedInventorySizes()
  {
    return $this->excludedInventorySizes;
  }
  
  public function setTargetedInventorySizes($targetedInventorySizes)
  {
    $this->targetedInventorySizes = $targetedInventorySizes;
  }
  
  public function getTargetedInventorySizes()
  {
    return $this->targetedInventorySizes;
  }
}


class_alias(InventorySizeTargeting::class, 'Google_Service_AuthorizedBuyersMarketplace_InventorySizeTargeting');
