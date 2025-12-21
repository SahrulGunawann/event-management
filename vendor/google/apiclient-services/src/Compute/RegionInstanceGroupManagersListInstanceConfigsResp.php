<?php


namespace Google\Service\Compute;

class RegionInstanceGroupManagersListInstanceConfigsResp extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = PerInstanceConfig::class;
  protected $itemsDataType = 'array';
  
  public $nextPageToken;
  protected $warningType = RegionInstanceGroupManagersListInstanceConfigsRespWarning::class;
  protected $warningDataType = '';

  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setWarning(RegionInstanceGroupManagersListInstanceConfigsRespWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(RegionInstanceGroupManagersListInstanceConfigsResp::class, 'Google_Service_Compute_RegionInstanceGroupManagersListInstanceConfigsResp');
