<?php


namespace Google\Service\MyBusinessLodging;

class GetGoogleUpdatedLodgingResponse extends \Google\Model
{
  
  public $diffMask;
  protected $lodgingType = Lodging::class;
  protected $lodgingDataType = '';

  
  public function setDiffMask($diffMask)
  {
    $this->diffMask = $diffMask;
  }
  
  public function getDiffMask()
  {
    return $this->diffMask;
  }
  
  public function setLodging(Lodging $lodging)
  {
    $this->lodging = $lodging;
  }
  
  public function getLodging()
  {
    return $this->lodging;
  }
}


class_alias(GetGoogleUpdatedLodgingResponse::class, 'Google_Service_MyBusinessLodging_GetGoogleUpdatedLodgingResponse');
