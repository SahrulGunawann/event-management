<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2FieldAppliedCapabilities extends \Google\Model
{
  
  public $canRead;
  
  public $canSearch;
  
  public $canWrite;

  
  public function setCanRead($canRead)
  {
    $this->canRead = $canRead;
  }
  
  public function getCanRead()
  {
    return $this->canRead;
  }
  
  public function setCanSearch($canSearch)
  {
    $this->canSearch = $canSearch;
  }
  
  public function getCanSearch()
  {
    return $this->canSearch;
  }
  
  public function setCanWrite($canWrite)
  {
    $this->canWrite = $canWrite;
  }
  
  public function getCanWrite()
  {
    return $this->canWrite;
  }
}


class_alias(GoogleAppsDriveLabelsV2FieldAppliedCapabilities::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2FieldAppliedCapabilities');
