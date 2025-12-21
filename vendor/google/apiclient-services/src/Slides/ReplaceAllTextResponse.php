<?php


namespace Google\Service\Slides;

class ReplaceAllTextResponse extends \Google\Model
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


class_alias(ReplaceAllTextResponse::class, 'Google_Service_Slides_ReplaceAllTextResponse');
