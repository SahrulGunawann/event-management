<?php


namespace Google\Service\Sheets;

class AddSlicerResponse extends \Google\Model
{
  protected $slicerType = Slicer::class;
  protected $slicerDataType = '';

  
  public function setSlicer(Slicer $slicer)
  {
    $this->slicer = $slicer;
  }
  
  public function getSlicer()
  {
    return $this->slicer;
  }
}


class_alias(AddSlicerResponse::class, 'Google_Service_Sheets_AddSlicerResponse');
