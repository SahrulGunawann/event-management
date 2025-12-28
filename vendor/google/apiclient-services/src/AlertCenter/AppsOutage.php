<?php


namespace Google\Service\AlertCenter;

class AppsOutage extends \Google\Collection
{
  
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_NEW = 'NEW';
  
  public const STATUS_ONGOING = 'ONGOING';
  
  public const STATUS_RESOLVED = 'RESOLVED';
  
  public const STATUS_FALSE_POSITIVE = 'FALSE_POSITIVE';
  
  public const STATUS_PARTIALLY_RESOLVED = 'PARTIALLY_RESOLVED';
  
  public const STATUS_MERGED = 'MERGED';
  
  public const STATUS_DOWNGRADED = 'DOWNGRADED';
  protected $collection_key = 'products';
  
  public $dashboardUri;
  
  public $incidentTrackingId;
  protected $mergeInfoType = MergeInfo::class;
  protected $mergeInfoDataType = '';
  
  public $nextUpdateTime;
  
  public $products;
  
  public $resolutionTime;
  
  public $status;

  
  public function setDashboardUri($dashboardUri)
  {
    $this->dashboardUri = $dashboardUri;
  }
  
  public function getDashboardUri()
  {
    return $this->dashboardUri;
  }
  
  public function setIncidentTrackingId($incidentTrackingId)
  {
    $this->incidentTrackingId = $incidentTrackingId;
  }
  
  public function getIncidentTrackingId()
  {
    return $this->incidentTrackingId;
  }
  
  public function setMergeInfo(MergeInfo $mergeInfo)
  {
    $this->mergeInfo = $mergeInfo;
  }
  
  public function getMergeInfo()
  {
    return $this->mergeInfo;
  }
  
  public function setNextUpdateTime($nextUpdateTime)
  {
    $this->nextUpdateTime = $nextUpdateTime;
  }
  
  public function getNextUpdateTime()
  {
    return $this->nextUpdateTime;
  }
  
  public function setProducts($products)
  {
    $this->products = $products;
  }
  
  public function getProducts()
  {
    return $this->products;
  }
  
  public function setResolutionTime($resolutionTime)
  {
    $this->resolutionTime = $resolutionTime;
  }
  
  public function getResolutionTime()
  {
    return $this->resolutionTime;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(AppsOutage::class, 'Google_Service_AlertCenter_AppsOutage');
