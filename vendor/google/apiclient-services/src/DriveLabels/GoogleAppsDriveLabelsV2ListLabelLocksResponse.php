<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2ListLabelLocksResponse extends \Google\Collection
{
  protected $collection_key = 'labelLocks';
  protected $labelLocksType = GoogleAppsDriveLabelsV2LabelLock::class;
  protected $labelLocksDataType = 'array';
  
  public $nextPageToken;

  
  public function setLabelLocks($labelLocks)
  {
    $this->labelLocks = $labelLocks;
  }
  
  public function getLabelLocks()
  {
    return $this->labelLocks;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleAppsDriveLabelsV2ListLabelLocksResponse::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2ListLabelLocksResponse');
