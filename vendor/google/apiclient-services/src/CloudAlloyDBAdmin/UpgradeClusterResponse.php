<?php


namespace Google\Service\CloudAlloyDBAdmin;

class UpgradeClusterResponse extends \Google\Collection
{
  
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_NOT_STARTED = 'NOT_STARTED';
  
  public const STATUS_IN_PROGRESS = 'IN_PROGRESS';
  
  public const STATUS_SUCCESS = 'SUCCESS';
  
  public const STATUS_FAILED = 'FAILED';
  
  public const STATUS_PARTIAL_SUCCESS = 'PARTIAL_SUCCESS';
  
  public const STATUS_CANCEL_IN_PROGRESS = 'CANCEL_IN_PROGRESS';
  
  public const STATUS_CANCELLED = 'CANCELLED';
  protected $collection_key = 'clusterUpgradeDetails';
  protected $clusterUpgradeDetailsType = ClusterUpgradeDetails::class;
  protected $clusterUpgradeDetailsDataType = 'array';
  
  public $message;
  
  public $status;

  
  public function setClusterUpgradeDetails($clusterUpgradeDetails)
  {
    $this->clusterUpgradeDetails = $clusterUpgradeDetails;
  }
  
  public function getClusterUpgradeDetails()
  {
    return $this->clusterUpgradeDetails;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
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


class_alias(UpgradeClusterResponse::class, 'Google_Service_CloudAlloyDBAdmin_UpgradeClusterResponse');
