<?php


namespace Google\Service\OracleDatabase;

class ExascaleDbStorageDetails extends \Google\Model
{
  
  public $availableSizeGbs;
  
  public $totalSizeGbs;

  
  public function setAvailableSizeGbs($availableSizeGbs)
  {
    $this->availableSizeGbs = $availableSizeGbs;
  }
  
  public function getAvailableSizeGbs()
  {
    return $this->availableSizeGbs;
  }
  
  public function setTotalSizeGbs($totalSizeGbs)
  {
    $this->totalSizeGbs = $totalSizeGbs;
  }
  
  public function getTotalSizeGbs()
  {
    return $this->totalSizeGbs;
  }
}


class_alias(ExascaleDbStorageDetails::class, 'Google_Service_OracleDatabase_ExascaleDbStorageDetails');
