<?php


namespace Google\Service\SASPortalTesting;

class SasPortalFrequencyRange extends \Google\Model
{
  
  public $highFrequencyMhz;
  
  public $lowFrequencyMhz;

  public function setHighFrequencyMhz($highFrequencyMhz)
  {
    $this->highFrequencyMhz = $highFrequencyMhz;
  }
  public function getHighFrequencyMhz()
  {
    return $this->highFrequencyMhz;
  }
  public function setLowFrequencyMhz($lowFrequencyMhz)
  {
    $this->lowFrequencyMhz = $lowFrequencyMhz;
  }
  public function getLowFrequencyMhz()
  {
    return $this->lowFrequencyMhz;
  }
}


class_alias(SasPortalFrequencyRange::class, 'Google_Service_SASPortalTesting_SasPortalFrequencyRange');
