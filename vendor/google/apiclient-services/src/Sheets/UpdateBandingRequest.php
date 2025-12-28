<?php


namespace Google\Service\Sheets;

class UpdateBandingRequest extends \Google\Model
{
  protected $bandedRangeType = BandedRange::class;
  protected $bandedRangeDataType = '';
  
  public $fields;

  
  public function setBandedRange(BandedRange $bandedRange)
  {
    $this->bandedRange = $bandedRange;
  }
  
  public function getBandedRange()
  {
    return $this->bandedRange;
  }
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
}


class_alias(UpdateBandingRequest::class, 'Google_Service_Sheets_UpdateBandingRequest');
