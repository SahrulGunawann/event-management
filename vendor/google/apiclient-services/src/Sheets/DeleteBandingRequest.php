<?php


namespace Google\Service\Sheets;

class DeleteBandingRequest extends \Google\Model
{
  
  public $bandedRangeId;

  
  public function setBandedRangeId($bandedRangeId)
  {
    $this->bandedRangeId = $bandedRangeId;
  }
  
  public function getBandedRangeId()
  {
    return $this->bandedRangeId;
  }
}


class_alias(DeleteBandingRequest::class, 'Google_Service_Sheets_DeleteBandingRequest');
