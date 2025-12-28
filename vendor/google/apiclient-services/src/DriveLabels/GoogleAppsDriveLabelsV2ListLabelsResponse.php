<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2ListLabelsResponse extends \Google\Collection
{
  protected $collection_key = 'labels';
  protected $labelsType = GoogleAppsDriveLabelsV2Label::class;
  protected $labelsDataType = 'array';
  
  public $nextPageToken;

  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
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


class_alias(GoogleAppsDriveLabelsV2ListLabelsResponse::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2ListLabelsResponse');
