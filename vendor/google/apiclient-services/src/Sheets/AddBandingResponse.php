<?php


namespace Google\Service\Sheets;

class AddBandingResponse extends \Google\Model
{
  protected $bandedRangeType = BandedRange::class;
  protected $bandedRangeDataType = '';

  
  public function setBandedRange(BandedRange $bandedRange)
  {
    $this->bandedRange = $bandedRange;
  }
  
  public function getBandedRange()
  {
    return $this->bandedRange;
  }
}


class_alias(AddBandingResponse::class, 'Google_Service_Sheets_AddBandingResponse');
