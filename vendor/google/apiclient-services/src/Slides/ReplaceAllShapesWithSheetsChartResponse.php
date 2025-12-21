<?php


namespace Google\Service\Slides;

class ReplaceAllShapesWithSheetsChartResponse extends \Google\Model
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


class_alias(ReplaceAllShapesWithSheetsChartResponse::class, 'Google_Service_Slides_ReplaceAllShapesWithSheetsChartResponse');
