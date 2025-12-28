<?php


namespace Google\Service\Translate;

class RomanizeTextResponse extends \Google\Collection
{
  protected $collection_key = 'romanizations';
  protected $romanizationsType = Romanization::class;
  protected $romanizationsDataType = 'array';

  
  public function setRomanizations($romanizations)
  {
    $this->romanizations = $romanizations;
  }
  
  public function getRomanizations()
  {
    return $this->romanizations;
  }
}


class_alias(RomanizeTextResponse::class, 'Google_Service_Translate_RomanizeTextResponse');
