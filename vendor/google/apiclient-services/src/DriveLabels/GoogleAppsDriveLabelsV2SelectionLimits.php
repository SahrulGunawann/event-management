<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2SelectionLimits extends \Google\Model
{
  protected $listLimitsType = GoogleAppsDriveLabelsV2ListLimits::class;
  protected $listLimitsDataType = '';
  
  public $maxChoices;
  
  public $maxDeletedChoices;
  
  public $maxDisplayNameLength;
  
  public $maxIdLength;

  
  public function setListLimits(GoogleAppsDriveLabelsV2ListLimits $listLimits)
  {
    $this->listLimits = $listLimits;
  }
  
  public function getListLimits()
  {
    return $this->listLimits;
  }
  
  public function setMaxChoices($maxChoices)
  {
    $this->maxChoices = $maxChoices;
  }
  
  public function getMaxChoices()
  {
    return $this->maxChoices;
  }
  
  public function setMaxDeletedChoices($maxDeletedChoices)
  {
    $this->maxDeletedChoices = $maxDeletedChoices;
  }
  
  public function getMaxDeletedChoices()
  {
    return $this->maxDeletedChoices;
  }
  
  public function setMaxDisplayNameLength($maxDisplayNameLength)
  {
    $this->maxDisplayNameLength = $maxDisplayNameLength;
  }
  
  public function getMaxDisplayNameLength()
  {
    return $this->maxDisplayNameLength;
  }
  
  public function setMaxIdLength($maxIdLength)
  {
    $this->maxIdLength = $maxIdLength;
  }
  
  public function getMaxIdLength()
  {
    return $this->maxIdLength;
  }
}


class_alias(GoogleAppsDriveLabelsV2SelectionLimits::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2SelectionLimits');
