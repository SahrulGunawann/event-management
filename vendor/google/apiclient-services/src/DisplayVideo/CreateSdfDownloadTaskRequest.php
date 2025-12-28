<?php


namespace Google\Service\DisplayVideo;

class CreateSdfDownloadTaskRequest extends \Google\Model
{
  
  public const VERSION_SDF_VERSION_UNSPECIFIED = 'SDF_VERSION_UNSPECIFIED';
  
  public const VERSION_SDF_VERSION_3_1 = 'SDF_VERSION_3_1';
  
  public const VERSION_SDF_VERSION_4 = 'SDF_VERSION_4';
  
  public const VERSION_SDF_VERSION_4_1 = 'SDF_VERSION_4_1';
  
  public const VERSION_SDF_VERSION_4_2 = 'SDF_VERSION_4_2';
  
  public const VERSION_SDF_VERSION_5 = 'SDF_VERSION_5';
  
  public const VERSION_SDF_VERSION_5_1 = 'SDF_VERSION_5_1';
  
  public const VERSION_SDF_VERSION_5_2 = 'SDF_VERSION_5_2';
  
  public const VERSION_SDF_VERSION_5_3 = 'SDF_VERSION_5_3';
  
  public const VERSION_SDF_VERSION_5_4 = 'SDF_VERSION_5_4';
  
  public const VERSION_SDF_VERSION_5_5 = 'SDF_VERSION_5_5';
  
  public const VERSION_SDF_VERSION_6 = 'SDF_VERSION_6';
  
  public const VERSION_SDF_VERSION_7 = 'SDF_VERSION_7';
  
  public const VERSION_SDF_VERSION_7_1 = 'SDF_VERSION_7_1';
  
  public const VERSION_SDF_VERSION_8 = 'SDF_VERSION_8';
  
  public const VERSION_SDF_VERSION_8_1 = 'SDF_VERSION_8_1';
  
  public const VERSION_SDF_VERSION_9 = 'SDF_VERSION_9';
  
  public const VERSION_SDF_VERSION_9_1 = 'SDF_VERSION_9_1';
  
  public const VERSION_SDF_VERSION_9_2 = 'SDF_VERSION_9_2';
  
  public $advertiserId;
  protected $idFilterType = IdFilter::class;
  protected $idFilterDataType = '';
  protected $inventorySourceFilterType = InventorySourceFilter::class;
  protected $inventorySourceFilterDataType = '';
  protected $parentEntityFilterType = ParentEntityFilter::class;
  protected $parentEntityFilterDataType = '';
  
  public $partnerId;
  
  public $version;

  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setIdFilter(IdFilter $idFilter)
  {
    $this->idFilter = $idFilter;
  }
  
  public function getIdFilter()
  {
    return $this->idFilter;
  }
  
  public function setInventorySourceFilter(InventorySourceFilter $inventorySourceFilter)
  {
    $this->inventorySourceFilter = $inventorySourceFilter;
  }
  
  public function getInventorySourceFilter()
  {
    return $this->inventorySourceFilter;
  }
  
  public function setParentEntityFilter(ParentEntityFilter $parentEntityFilter)
  {
    $this->parentEntityFilter = $parentEntityFilter;
  }
  
  public function getParentEntityFilter()
  {
    return $this->parentEntityFilter;
  }
  
  public function setPartnerId($partnerId)
  {
    $this->partnerId = $partnerId;
  }
  
  public function getPartnerId()
  {
    return $this->partnerId;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(CreateSdfDownloadTaskRequest::class, 'Google_Service_DisplayVideo_CreateSdfDownloadTaskRequest');
