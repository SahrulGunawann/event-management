<?php


namespace Google\Service\Compute;

class InstanceGroupManagersListPerInstanceConfigsResp extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = PerInstanceConfig::class;
  protected $itemsDataType = 'array';
  
  public $nextPageToken;
  protected $warningType = InstanceGroupManagersListPerInstanceConfigsRespWarning::class;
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
  
  public function setWarning(InstanceGroupManagersListPerInstanceConfigsRespWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(InstanceGroupManagersListPerInstanceConfigsResp::class, 'Google_Service_Compute_InstanceGroupManagersListPerInstanceConfigsResp');
