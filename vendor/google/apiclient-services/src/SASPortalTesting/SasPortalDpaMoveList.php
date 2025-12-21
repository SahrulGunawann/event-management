<?php


namespace Google\Service\SASPortalTesting;

class SasPortalDpaMoveList extends \Google\Model
{
  
  public $dpaId;
  protected $frequencyRangeType = SasPortalFrequencyRange::class;
  protected $frequencyRangeDataType = '';

  
  public function setDpaId($dpaId)
  {
    $this->dpaId = $dpaId;
  }
  
  public function getDpaId()
  {
    return $this->dpaId;
  }
  
  public function setFrequencyRange(SasPortalFrequencyRange $frequencyRange)
  {
    $this->frequencyRange = $frequencyRange;
  }
  
  public function getFrequencyRange()
  {
    return $this->frequencyRange;
  }
}


class_alias(SasPortalDpaMoveList::class, 'Google_Service_SASPortalTesting_SasPortalDpaMoveList');
