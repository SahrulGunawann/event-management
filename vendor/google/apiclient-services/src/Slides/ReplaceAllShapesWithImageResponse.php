<?php


namespace Google\Service\Slides;

class ReplaceAllShapesWithImageResponse extends \Google\Model
{
  
  public $occurrencesChanged;

  
  public function setOccurrencesChanged($occurrencesChanged)
  {
    $this->occurrencesChanged = $occurrencesChanged;
  }
  
  public function getOccurrencesChanged()
  {
    return $this->occurrencesChanged;
  }
}


class_alias(ReplaceAllShapesWithImageResponse::class, 'Google_Service_Slides_ReplaceAllShapesWithImageResponse');
